<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'country',
        'account_balance',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'account_balance' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function transfers()
    {
        return $this->hasMany(Transfer::class);
    }

    public function getActiveTransfersAttribute()
    {
        return $this->transfers()->whereIn('status', ['pending', 'processing'])->count();
    }

    public function getCompletedTransfersAttribute()
    {
        return $this->transfers()->where('status', 'completed')->count();
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function getScheduledInvoicesAttribute()
    {
        return $this->invoices()->where('status', 'scheduled')->count();
    }

    public function getOverdueInvoicesAttribute()
    {
        return $this->invoices()->where('status', 'overdue')->count();
    }

    public function getCompletedInvoicesAttribute()
    {
        return $this->invoices()->where('status', 'completed')->count();
    }

    public function getSuspendedInvoicesAttribute()
    {
        return $this->invoices()->where('status', 'suspended')->count();
    }
}
