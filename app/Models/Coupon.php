<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Carbon;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'description',
        'discount_type',
        'discount_value',
        'is_active',
        'valid_from',
        'valid_until',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'discount_value' => 'decimal:2',
        'valid_from' => 'date',
        'valid_until' => 'date',
    ];

    /**
     * Relasi Many-to-Many ke Event.
     */
    public function events(): BelongsToMany
    {
        return $this->belongsToMany(Event::class, 'coupon_event');
    }

    /**
     * Memeriksa apakah kupon masih berlaku.
     */
    public function isValid(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        $today = now()->startOfDay();

        if ($this->valid_from && Carbon::parse($this->valid_from)->startOfDay()->gt($today)) {
            return false;
        }

        if ($this->valid_until && Carbon::parse($this->valid_until)->endOfDay()->lt($today)) {
            return false;
        }

        return true;
    }
}
