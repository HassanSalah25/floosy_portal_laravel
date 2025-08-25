<?php

namespace App\Http\Controllers;

use App\Models\Transfer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TransferController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $transfers = Auth::user()->transfers()
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $stats = [
            'total_transfers' => Auth::user()->transfers()->count(),
            'active_transfers' => Auth::user()->active_transfers,
            'completed_transfers' => Auth::user()->completed_transfers,
            'total_amount' => Auth::user()->transfers()->where('status', 'completed')->sum('amount'),
        ];

        return view('transfers.index', compact('transfers', 'stats'));
    }

    public function create()
    {
        $currencies = ['USD', 'EUR', 'GBP', 'SAR', 'AED', 'KWD', 'QAR', 'BHD', 'OMR'];
        return view('transfers.create', compact('currencies'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1|max:1000000',
            'currency' => 'required|in:USD,EUR,GBP,SAR,AED,KWD,QAR,BHD,OMR',
            'recipient_name' => 'required|string|max:255',
            'recipient_account' => 'required|string|max:255',
            'bank_name' => 'required|string|max:255',
            'swift_code' => 'nullable|string|max:11',
            'iban' => 'nullable|string|max:34',
            'description' => 'nullable|string|max:1000',
            'transfer_date' => 'nullable|date',
        ]);

        // حساب الرسوم (مثال: 2% من المبلغ)
        $processingFee = $request->amount * 0.02;
        $totalAmount = $request->amount + $processingFee;

        // التحقق من رصيد الحساب
        if (Auth::user()->account_balance < $totalAmount) {
            return back()->withErrors(['amount' => 'رصيد الحساب غير كافي لإتمام هذه العملية']);
        }

        $transfer = Transfer::create([
            'user_id' => Auth::id(),
            'amount' => $request->amount,
            'currency' => $request->currency,
            'status' => 'pending',
            'transfer_date' => $request->transfer_date ?? now()->addDays(2),
            'reference_number' => 'TRX' . strtoupper(Str::random(8)),
            'description' => $request->description,
            'recipient_name' => $request->recipient_name,
            'recipient_account' => $request->recipient_account,
            'bank_name' => $request->bank_name,
            'swift_code' => $request->swift_code,
            'iban' => $request->iban,
            'processing_fee' => $processingFee,
            'total_amount' => $totalAmount,
        ]);

        // خصم المبلغ من رصيد الحساب
        Auth::user()->decrement('account_balance', $totalAmount);

        return redirect()->route('transfers.show', $transfer)
            ->with('success', 'تم إنشاء طلب التحويل بنجاح');
    }

    public function show(Transfer $transfer)
    {
        if ($transfer->user_id !== Auth::id()) {
            abort(403);
        }

        return view('transfers.show', compact('transfer'));
    }

    public function cancel(Transfer $transfer)
    {
        if ($transfer->user_id !== Auth::id()) {
            abort(403);
        }

        if (!in_array($transfer->status, ['pending', 'processing'])) {
            return back()->withErrors(['status' => 'لا يمكن إلغاء التحويل في هذه الحالة']);
        }

        $transfer->update(['status' => 'cancelled']);

        // إعادة المبلغ إلى رصيد الحساب
        Auth::user()->increment('account_balance', $transfer->total_amount);

        return redirect()->route('transfers.index')
            ->with('success', 'تم إلغاء التحويل بنجاح');
    }

    public function walletTransfer(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1|max:1000000',
            'currency' => 'required|in:USD,EUR,GBP,SAR,AED,KWD,QAR,BHD,OMR',
            'to_user_id' => 'nullable|exists:users,id',
            'to_email' => 'nullable|email',
        ]);

        if (!$request->to_user_id && !$request->to_email) {
            return back()->withErrors(['to_user' => 'يرجى تحديد المستلم عبر المعرف أو البريد الإلكتروني']);
        }

        $senderId = Auth::id();
        $recipient = $request->to_user_id
            ? User::find($request->to_user_id)
            : User::where('email', $request->to_email)->first();

        if (!$recipient) {
            return back()->withErrors(['to_user' => 'المستلم غير موجود']);
        }

        if ($recipient->id === $senderId) {
            return back()->withErrors(['to_user' => 'لا يمكن التحويل إلى نفس الحساب']);
        }

        DB::transaction(function () use ($request, $senderId, $recipient) {
            // ترتيب الأقفال لتفادي تعارضات الأقفال
            $firstId = min($senderId, $recipient->id);
            $secondId = max($senderId, $recipient->id);

            $firstUser = User::where('id', $firstId)->lockForUpdate()->firstOrFail();
            $secondUser = User::where('id', $secondId)->lockForUpdate()->firstOrFail();

            $sender = $firstUser->id === $senderId ? $firstUser : $secondUser;
            $receiver = $firstUser->id === $recipient->id ? $firstUser : $secondUser;

            $amount = (float) $request->amount;

            if ($sender->account_balance < $amount) {
                throw new \RuntimeException('رصيد غير كافٍ في محفظة المرسل');
            }

            // خصم من المرسل وإيداع للمستلم
            $sender->account_balance = $sender->account_balance - $amount;
            $receiver->account_balance = $receiver->account_balance + $amount;
            $sender->save();
            $receiver->save();

            // إنشاء سجل تحويل للمُرسل (اختياري: يمكن إنشاء سجلين للشفافية)
            Transfer::create([
                'user_id' => $sender->id,
                'amount' => $amount,
                'currency' => $request->currency,
                'status' => 'completed',
                'transfer_date' => now(),
                'reference_number' => 'WTX' . strtoupper(Str::random(10)),
                'description' => 'تحويل محفظة إلى محفظة للمستخدم #' . $receiver->id,
                'recipient_name' => $receiver->name,
                'recipient_account' => 'WALLET:' . $receiver->id,
                'bank_name' => 'WALLET',
                'swift_code' => null,
                'iban' => null,
                'processing_fee' => 0,
                'total_amount' => $amount,
                'notes' => null,
            ]);
        });

        return back()->with('success', 'تم تنفيذ تحويل المحفظة بنجاح');
    }
}
