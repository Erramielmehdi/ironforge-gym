<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'member_id', 'subscription_id', 'amount',
        'status', 'payment_method', 'reference_number', 'payment_date', 'notes',
    ];

    protected $casts = ['payment_date' => 'date', 'amount' => 'decimal:2'];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }

    public function statusBadge(): string
    {
        return match ($this->status) {
            'paid'    => 'success',
            'pending' => 'warning',
            'failed'  => 'danger',
            default   => 'secondary',
        };
    }
}
