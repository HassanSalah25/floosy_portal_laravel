<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transfer extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'amount',
        'currency',
        'status',
        'transfer_date',
        'reference_number',
        'description',
        'recipient_name',
        'recipient_account',
        'bank_name',
        'swift_code',
        'iban',
        'processing_fee',
        'total_amount',
        'notes'
    ];

    protected $casts = [
        'transfer_date' => 'datetime',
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
            'pending' => '<span class="badge bg-warning">قيد الانتظار</span>',
            'processing' => '<span class="badge bg-info">قيد المعالجة</span>',
            'completed' => '<span class="badge bg-success">مكتمل</span>',
            'failed' => '<span class="badge bg-danger">فشل</span>',
            'cancelled' => '<span class="badge bg-secondary">ملغي</span>',
            default => '<span class="badge bg-secondary">غير محدد</span>'
        };
    }

    public function getStatusTextAttribute(): string
    {
        return match($this->status) {
            'pending' => 'قيد الانتظار',
            'processing' => 'قيد المعالجة',
            'completed' => 'مكتمل',
            'failed' => 'فشل',
            'cancelled' => 'ملغي',
            default => 'غير محدد'
        };
    }
}
