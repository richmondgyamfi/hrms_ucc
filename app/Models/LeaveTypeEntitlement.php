<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A leave type's entitlement for one staff group.
 */
class LeaveTypeEntitlement extends Model
{
    protected $fillable = [
        'leave_type_id',
        'staff_group',
        'days',
    ];

    protected function casts(): array
    {
        return [
            'days' => 'integer',
        ];
    }

    public function leaveType(): BelongsTo
    {
        return $this->belongsTo(LeaveType::class);
    }
}
