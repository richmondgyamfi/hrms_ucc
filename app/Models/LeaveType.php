<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LeaveType extends Model
{
    /** @use HasFactory<\Database\Factories\LeaveTypeFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'annual_entitlement_days',
        'active',
    ];

    protected function casts(): array
    {
        return [
            'annual_entitlement_days' => 'integer',
            'active' => 'boolean',
        ];
    }

    public function leaveApplications(): HasMany
    {
        return $this->hasMany(LeaveApplication::class);
    }

    public function entitlements(): HasMany
    {
        return $this->hasMany(LeaveTypeEntitlement::class);
    }

    /**
     * The entitlement for a staff group, falling back to the university-wide figure where HR has
     * not given that group its own.
     */
    public function entitlementFor(?string $staffGroup): int
    {
        if ($staffGroup === null) {
            return $this->annual_entitlement_days;
        }

        $days = $this->relationLoaded('entitlements')
            ? $this->entitlements->firstWhere('staff_group', $staffGroup)?->days
            : $this->entitlements()->where('staff_group', $staffGroup)->value('days');

        return $days ?? $this->annual_entitlement_days;
    }
}
