<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Carbon\Carbon;

class InvoiceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $invoices = Auth::user()->invoices()
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $stats = [
            'total_invoices' => Auth::user()->invoices()->count(),
            'scheduled_invoices' => Auth::user()->scheduled_invoices,
            'overdue_invoices' => Auth::user()->overdue_invoices,
            'completed_invoices' => Auth::user()->completed_invoices,
            'suspended_invoices' => Auth::user()->suspended_invoices,
            'total_amount' => Auth::user()->invoices()->where('status', 'completed')->sum('amount'),
        ];

        return view('invoices.index', compact('invoices', 'stats'));
    }

    public function create()
    {
        $currencies = ['SAR', 'USD', 'EUR', 'GBP', 'AED', 'KWD', 'QAR', 'BHD', 'OMR'];
        return view('invoices.create', compact('currencies'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1|max:1000000',
            'currency' => 'required|in:SAR,USD,EUR,GBP,AED,KWD,QAR,BHD,OMR',
            'due_date' => 'required|date|after:today',
            'recipient_name' => 'required|string|max:255',
            'recipient_account' => 'required|string|max:255',
            'bank_name' => 'required|string|max:255',
            'swift_code' => 'nullable|string|max:11',
            'iban' => 'nullable|string|max:34',
            'description' => 'nullable|string|max:1000',
        ]);

        // حساب الرسوم (مثال: 2% من المبلغ)
        $processingFee = $request->amount * 0.02;
        $totalAmount = $request->amount + $processingFee;

        // التحقق من رصيد الحساب
        if (Auth::user()->account_balance < $totalAmount) {
            return back()->withErrors(['amount' => 'رصيد الحساب غير كافي لإتمام هذه العملية']);
        }

        // حساب مجموع الفواتير المعلقة في آخر 10 دقائق
        $recentSuspendedInvoices = Auth::user()->invoices()
            ->where('status', 'suspended')
            ->where('created_at', '>=', Carbon::now()->subMinutes(10))
            ->sum('amount');

        $totalAmountInWindow = $recentSuspendedInvoices + $request->amount;
        
        // تحديد حالة الفاتورة بناءً على المجموع
        if ($totalAmountInWindow >= 50) {
            $status = 'scheduled';
            $scheduledDate = Carbon::now()->addMinutes(10);
            $nextPaymentAttempt = $scheduledDate->copy()->addMinutes(10);
            
            // تحديث جميع الفواتير المعلقة في النافذة الزمنية إلى مجدولة
            Auth::user()->invoices()
                ->where('status', 'suspended')
                ->where('created_at', '>=', Carbon::now()->subMinutes(10))
                ->update([
                    'status' => 'scheduled',
                    'scheduled_date' => $scheduledDate,
                    'next_payment_attempt' => $nextPaymentAttempt,
                ]);
        } else {
            $status = 'suspended';
            $scheduledDate = null;
            $nextPaymentAttempt = null;
        }

        $invoice = Invoice::create([
            'user_id' => Auth::id(),
            'invoice_number' => 'INV' . strtoupper(Str::random(8)),
            'amount' => $request->amount,
            'currency' => $request->currency,
            'status' => $status,
            'due_date' => $request->due_date,
            'scheduled_date' => $scheduledDate,
            'description' => $request->description,
            'recipient_name' => $request->recipient_name,
            'recipient_account' => $request->recipient_account,
            'bank_name' => $request->bank_name,
            'swift_code' => $request->swift_code,
            'iban' => $request->iban,
            'processing_fee' => $processingFee,
            'total_amount' => $totalAmount,
            'next_payment_attempt' => $nextPaymentAttempt,
        ]);

        // خصم المبلغ من رصيد الحساب
        Auth::user()->decrement('account_balance', $totalAmount);

        if ($status === 'scheduled') {
            return redirect()->route('invoices.show', $invoice)
                ->with('success', 'تم إنشاء الفاتورة بنجاح وستتم معالجتها خلال 10 دقائق');
        } else {
            return redirect()->route('invoices.show', $invoice)
                ->with('success', 'تم إنشاء الفاتورة بنجاح. الفاتورة معلقة حتى يصل مجموع الفواتير إلى 50 ريال أو أكثر');
        }
    }

    public function show(Invoice $invoice)
    {
        if ($invoice->user_id !== Auth::id()) {
            abort(403);
        }

        return view('invoices.show', compact('invoice'));
    }

    public function cancel(Invoice $invoice)
    {
        if ($invoice->user_id !== Auth::id()) {
            abort(403);
        }

        if (!in_array($invoice->status, ['scheduled', 'pending'])) {
            return back()->withErrors(['status' => 'لا يمكن إلغاء الفاتورة في هذه الحالة']);
        }

        $invoice->update(['status' => 'cancelled']);

        // إعادة المبلغ إلى رصيد الحساب
        Auth::user()->increment('account_balance', $invoice->total_amount);

        return redirect()->route('invoices.index')
            ->with('success', 'تم إلغاء الفاتورة بنجاح');
    }

    public function retry(Invoice $invoice)
    {
        if ($invoice->user_id !== Auth::id()) {
            abort(403);
        }

        if (!in_array($invoice->status, ['failed', 'overdue'])) {
            return back()->withErrors(['status' => 'لا يمكن إعادة محاولة الفاتورة في هذه الحالة']);
        }

        // إعادة جدولة الفاتورة خلال 10 دقائق
        $scheduledDate = Carbon::now()->addMinutes(10);
        $nextPaymentAttempt = $scheduledDate->copy()->addMinutes(10);

        $invoice->update([
            'status' => 'scheduled',
            'scheduled_date' => $scheduledDate,
            'next_payment_attempt' => $nextPaymentAttempt,
            'payment_attempts' => $invoice->payment_attempts + 1,
        ]);

        return redirect()->route('invoices.show', $invoice)
            ->with('success', 'تم إعادة جدولة الفاتورة بنجاح');
    }
}
