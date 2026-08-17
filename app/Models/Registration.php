<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Registration extends Model
{
    protected $fillable = [
        'participant_id',
        'event_id',
        'registered_at',
        'nik',
        'full_name',
        'email',
        'phone',
        'gender',
        'jersey_size',
        'coupon_code',
        'final_price',
        'payment_status',
        'midtrans_order_id',
        'snap_token',
        'paid_at',
        'bib_number',
        'expired_at',
    ];

    protected $casts = [
        'registered_at'  => 'datetime',
        'final_price'    => 'decimal:2',
        'paid_at'        => 'datetime',
        'expired_at'     => 'datetime',
    ];

    public function participant(): BelongsTo
    {
        return $this->belongsTo(Participant::class);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    public function isPending(): bool
    {
        return $this->payment_status === 'pending';
    }

    public function isFailed(): bool
    {
        return $this->payment_status === 'failed';
    }

    public function isExpired(): bool
    {
        return $this->isPending()
            && $this->expired_at !== null
            && $this->expired_at->isPast();
    }

    public function scopeExpired($query)
    {
        return $query->where('payment_status', 'pending')
                     ->whereNotNull('expired_at')
                     ->where('expired_at', '<', now());
    }
}
