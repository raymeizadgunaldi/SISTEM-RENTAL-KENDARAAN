<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'vehicle_id', 'driver_id',
    'booking_date', 'start_date', 'end_date', 'actual_return_date',
    'start_mileage', 'end_mileage', 'total_price', 'status',
])]
class Rental extends Model
{
    use HasFactory;

    protected $casts = [
        'booking_date' => 'datetime',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'actual_return_date' => 'datetime',
    ];

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Calculate duration in days between start and end dates.
     */
    public function getDurationDaysAttribute(): int
    {
        return (int) $this->start_date->diffInDays($this->end_date) ?: 1;
    }
}
