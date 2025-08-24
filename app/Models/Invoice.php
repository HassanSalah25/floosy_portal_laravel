<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'invoice_number',
        'amount',
        'currency',
        'status',
        'due_date',
        'scheduled_date',
        'description',
        'recipient_name',
        'recipient_account',
        'bank_name',
        'swift_code',
        'iban',
        'processing_fee',
        'total_amount',
        'notes',
        'payment_attempts',
        'last_payment_attempt',
        'next_payment_attempt'
    ];

    protected $casts = [
        'due_date' => 'datetime',
        'scheduled_date' => 'datetime',
        'last_payment_attempt' => 'datetime',
        'next_payment_attempt' => 'datetime',
        'amount' => 'decimal:2',
        'processing_fee' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'scheduled' => '<span class="badge bg-info">مجدولة</span>',
            'pending' => '<span class="badge bg-warning">قيد الانتظار</span>',
            'processing' => '<span class="badge bg-primary">قيد المعالجة</span>',
            'completed' => '<span class="badge bg-success">مكتملة</span>',
            'failed' => '<span class="badge bg-danger">فشل</span>',
            'overdue' => '<span class="badge bg-danger">متأخرة</span>',
            'cancelled' => '<span class="badge bg-secondary">ملغية</span>',
            'suspended' => '<span class="badge bg-dark">معلقة</span>',
            default => '<span class="badge bg-secondary">غير محدد</span>'
        };
    }

    public function getStatusTextAttribute(): string
    {
        return match($this->status) {
            'scheduled' => 'مجدولة',
            'pending' => 'قيد الانتظار',
            'processing' => 'قيد المعالجة',
            'completed' => 'مكتملة',
            'failed' => 'فشل',
            'overdue' => 'متأخرة',
            'cancelled' => 'ملغية',
            'suspended' => 'معلقة',
            default => 'غير محدد'
        };
    }

    public function getDaysUntilDueAttribute(): int
    {
        if (!$this->due_date) return 0;
        return max(0, Carbon::now()->diffInDays($this->due_date, false));
    }

    public function getIsOverdueAttribute(): bool
    {
        return $this->due_date && Carbon::now()->isAfter($this->due_date);
    }

    public function getNextPaymentAttemptFormattedAttribute(): string
    {
        if (!$this->next_payment_attempt) return 'غير محدد';
        return $this->next_payment_attempt->format('Y-m-d H:i:s');
    }

    public function scopeScheduled($query)
    {
        return $query->where('status', 'scheduled');
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', 'overdue');
    }

    public function scopePending($query)
    {
        return $query->whereIn('status', ['pending', 'processing']);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeSuspended($query)
    {
        return $query->where('status', 'suspended');
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', ['scheduled', 'pending', 'processing']);
    }
}
