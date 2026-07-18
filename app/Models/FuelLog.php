<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['vehicle_id', 'driver_id', 'log_date', 'liters', 'cost', 'odometer', 'receipt_image_path'])]
class FuelLog extends Model
{
    use HasFactory;

    protected $casts = [
        'log_date' => 'datetime',
    ];

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    /**
     * Cost per liter calculated from stored values.
     */
    public function getCostPerLiterAttribute(): float
    {
        return $this->liters > 0 ? round($this->cost / $this->liters, 0) : 0;
    }
}
