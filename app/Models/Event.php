<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'event_date',
        'max_quota',
        'remaining_quota',
        'price',
        'city_id',
        'category_id',
    ];

    protected $casts = [
        'event_date' => 'datetime',
        'price'      => 'decimal:2',
    ];

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function coupons(): BelongsToMany
    {
        return $this->belongsToMany(Coupon::class, 'coupon_event');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    public function getQuotaPercentageAttribute(): int
    {
        if ($this->max_quota <= 0) {
            return 0;
        }

        $filled = $this->max_quota - $this->remaining_quota;

        return (int) round(($filled / $this->max_quota) * 100);
    }

    public function getStatusAttribute(): string
    {
        if ($this->event_date->isPast()) {
            return 'completed';
        }

        if ($this->remaining_quota <= 0) {
            return 'waitlisted';
        }

        return 'active';
    }
}
