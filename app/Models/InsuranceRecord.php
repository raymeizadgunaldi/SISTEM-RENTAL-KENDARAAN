<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable(['vehicle_id', 'provider_name', 'policy_number', 'start_date', 'end_date', 'premium_cost', 'coverage_details', 'status'])]
class InsuranceRecord extends Model
{
    use HasFactory;

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    /**
     * Scope: Records expiring within the next N days.
     */
    public function scopeExpiringSoon($query, int $days = 30)
    {
        return $query->where('status', 'Active')
            ->where('end_date', '>=', now()->toDateString())
            ->where('end_date', '<=', now()->addDays($days)->toDateString());
    }

    /**
     * Dynamically resolve current status.
     */
    public function isExpired(): bool
    {
        return $this->end_date->lt(now()->startOfDay());
    }
}
