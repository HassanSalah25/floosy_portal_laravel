<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use Illuminate\Console\Command;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class ProcessScheduledInvoices extends Command
{
    protected $signature = 'invoices:process-scheduled';
    protected $description = 'معالجة الفواتير المجدولة كل 10 دقائق';

    public function handle()
    {
        $this->info('بدء معالجة الفواتير المجدولة...');

        // البحث عن الفواتير المجدولة التي حان وقت معالجتها
        $scheduledInvoices = Invoice::where('status', 'scheduled')
            ->where('scheduled_date', '<=', Carbon::now())
            ->get();

        $this->info("تم العثور على {$scheduledInvoices->count()} فاتورة للمعالجة");

        foreach ($scheduledInvoices as $invoice) {
            $this->processInvoice($invoice);
        }

        // تحديث الفواتير المتأخرة
        $this->updateOverdueInvoices();

        // فحص الفواتير المعلقة وإعادة تقييمها
        $this->reevaluateSuspendedInvoices();

        $this->info('تم الانتهاء من معالجة الفواتير المجدولة');
    }

    private function processInvoice(Invoice $invoice)
    {
        try {
            $this->info("معالجة الفاتورة: {$invoice->invoice_number}");

            // تحديث حالة الفاتورة إلى قيد المعالجة
            $invoice->update([
                'status' => 'processing',
                'last_payment_attempt' => Carbon::now(),
                'payment_attempts' => $invoice->payment_attempts + 1,
            ]);

            // محاكاة عملية المعالجة (في التطبيق الحقيقي ستكون عملية دفع فعلية)
            $this->simulatePaymentProcessing($invoice);

            // تحديث تاريخ المحاولة التالية (10 دقائق من الآن)
            $nextAttempt = Carbon::now()->addMinutes(10);
            $invoice->update(['next_payment_attempt' => $nextAttempt]);

            // التحقق من تاريخ الاستحقاق
            if ($invoice->due_date && Carbon::now()->isAfter($invoice->due_date)) {
                $invoice->update(['status' => 'overdue']);
                $this->warn("الفاتورة {$invoice->invoice_number} أصبحت متأخرة");
            }

            $this->info("تم معالجة الفاتورة: {$invoice->invoice_number} بنجاح");

        } catch (\Exception $e) {
            Log::error("خطأ في معالجة الفاتورة {$invoice->invoice_number}: " . $e->getMessage());
            
            $invoice->update([
                'status' => 'failed',
                'last_payment_attempt' => Carbon::now(),
            ]);

            $this->error("فشل في معالجة الفاتورة: {$invoice->invoice_number}");
        }
    }

    private function simulatePaymentProcessing(Invoice $invoice)
    {
        // محاكاة تأخير في المعالجة
        sleep(1);

        // محاكاة نجاح أو فشل العملية (90% نجاح)
        $success = rand(1, 100) <= 90;

        if ($success) {
            $invoice->update(['status' => 'completed']);
        } else {
            $invoice->update(['status' => 'failed']);
        }
    }

    private function updateOverdueInvoices()
    {
        // البحث عن الفواتير التي انتهت مهلة الاستحقاق
        $overdueInvoices = Invoice::whereIn('status', ['pending', 'processing'])
            ->where('due_date', '<', Carbon::now())
            ->get();

        foreach ($overdueInvoices as $invoice) {
            $invoice->update(['status' => 'overdue']);
            $this->warn("تم تحديث حالة الفاتورة {$invoice->invoice_number} إلى متأخرة");
        }

        $this->info("تم تحديث {$overdueInvoices->count()} فاتورة متأخرة");
    }

    private function reevaluateSuspendedInvoices()
    {
        $this->info('إعادة تقييم الفواتير المعلقة...');

        // البحث عن الفواتير المعلقة في نافذة 10 دقائق
        $suspendedInvoices = Invoice::where('status', 'suspended')
            ->where('created_at', '>=', Carbon::now()->subMinutes(10))
            ->get();

        if ($suspendedInvoices->count() > 0) {
            $totalAmount = $suspendedInvoices->sum('amount');
            
            if ($totalAmount >= 50) {
                $this->info("مجموع الفواتير المعلقة: {$totalAmount} ريال - يتم جدولتها");
                
                // جدولة جميع الفواتير المعلقة
                $scheduledDate = Carbon::now()->addMinutes(10);
                $nextPaymentAttempt = $scheduledDate->copy()->addMinutes(10);
                
                foreach ($suspendedInvoices as $invoice) {
                    $invoice->update([
                        'status' => 'scheduled',
                        'scheduled_date' => $scheduledDate,
                        'next_payment_attempt' => $nextPaymentAttempt,
                    ]);
                    
                    $this->info("تم جدولة الفاتورة: {$invoice->invoice_number}");
                }
            } else {
                $this->info("مجموع الفواتير المعلقة: {$totalAmount} ريال - تبقى معلقة");
            }
        } else {
            $this->info('لا توجد فواتير معلقة في النافذة الزمنية');
        }
    }
}
