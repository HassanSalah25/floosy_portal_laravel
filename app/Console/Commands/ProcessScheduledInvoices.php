<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use App\Models\Transfer;
use App\Models\User;
use Illuminate\Console\Command;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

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

            // تنفيذ التحويل عبر المحفظة
            $this->processWalletTransfer($invoice);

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

    private function processWalletTransfer(Invoice $invoice)
    {
        DB::transaction(function () use ($invoice) {
            // قفل سجل المستخدم أثناء التحقق من الرصيد لتجنب السباقات
            $user = User::where('id', $invoice->user_id)->lockForUpdate()->firstOrFail();

            $amountToCharge = $invoice->total_amount ?? $invoice->amount;

            if ($user->account_balance < $amountToCharge) {
                // رصيد غير كافٍ
                $invoice->update(['status' => 'failed']);
                Log::warning("Insufficient wallet balance for invoice {$invoice->invoice_number} (user {$user->id})");
                return;
            }

            // خصم المبلغ
            $user->account_balance = $user->account_balance - $amountToCharge;
            $user->save();

            // إنشاء تحويل مرتبط ببيانات الفاتورة
            $reference = $this->generateReferenceNumber();

            Transfer::create([
                'user_id' => $user->id,
                'amount' => $invoice->amount,
                'currency' => $invoice->currency,
                'status' => 'completed',
                'transfer_date' => Carbon::now(),
                'reference_number' => $reference,
                'description' => $invoice->description,
                'recipient_name' => $invoice->recipient_name,
                'recipient_account' => $invoice->recipient_account,
                'bank_name' => $invoice->bank_name,
                'swift_code' => $invoice->swift_code,
                'iban' => $invoice->iban,
                'processing_fee' => $invoice->processing_fee ?? 0,
                'total_amount' => $invoice->total_amount ?? $invoice->amount,
                'notes' => $invoice->notes,
            ]);

            // تحديث حالة الفاتورة إلى مكتملة
            $invoice->update(['status' => 'completed']);
        });
    }

    private function generateReferenceNumber(): string
    {
        // مرجع بسيط وفريد نسبياً
        return 'TR-' . strtoupper(uniqid()) . '-' . now()->format('YmdHis');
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
