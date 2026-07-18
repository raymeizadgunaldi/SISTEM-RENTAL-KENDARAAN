<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['category_id', 'brand', 'model', 'license_plate', 'year', 'color', 'status', 'fuel_type', 'current_mileage', 'last_service_mileage', 'photo'])]
class Vehicle extends Model
{
    use HasFactory;

    public function category(): BelongsTo
    {
        return $this->belongsTo(VehicleCategory::class, 'category_id');
    }
}
