<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveApplication extends Model
{
    /** @use HasFactory<\Database\Factories\LeaveApplicationFactory> */
    use HasFactory;

    public const STATUS_PENDING_HOD = 'pending_hod';

    public const STATUS_PENDING_HR = 'pending_hr';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'staff_id',
        'leave_type_id',
        'start_date',
        'end_date',
        'days',
        'reason',
        'status',
        'hod_id',
        'hod_acted_at',
        'hr_id',
        'hr_acted_at',
        'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'days' => 'integer',
            'hod_acted_at' => 'datetime',
            'hr_acted_at' => 'datetime',
        ];
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }

    public function leaveType(): BelongsTo
    {
        return $this->belongsTo(LeaveType::class);
    }

    public function hod(): BelongsTo
    {
        return $this->belongsTo(User::class, 'hod_id');
    }

    public function hr(): BelongsTo
    {
        return $this->belongsTo(User::class, 'hr_id');
    }

    public function isPendingHod(): bool
    {
        return $this->status === self::STATUS_PENDING_HOD;
    }

    public function isPendingHr(): bool
    {
        return $this->status === self::STATUS_PENDING_HR;
    }

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function isRejected(): bool
    {
        return $this->status === self::STATUS_REJECTED;
    }

    /**
     * A human-friendly label for the current status.
     */
    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING_HOD => 'Pending HOD',
            self::STATUS_PENDING_HR => 'Pending HR',
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_REJECTED => 'Rejected',
            default => ucfirst($this->status),
        };
    }

    public function approveByHod(User $hod): void
    {
        $this->update([
            'status' => self::STATUS_PENDING_HR,
            'hod_id' => $hod->id,
            'hod_acted_at' => now(),
        ]);
    }

    public function rejectByHod(User $hod, string $reason): void
    {
        $this->update([
            'status' => self::STATUS_REJECTED,
            'hod_id' => $hod->id,
            'hod_acted_at' => now(),
            'rejection_reason' => $reason,
        ]);
    }

    public function approveByHr(User $hr): void
    {
        $this->update([
            'status' => self::STATUS_APPROVED,
            'hr_id' => $hr->id,
            'hr_acted_at' => now(),
        ]);
    }

    public function rejectByHr(User $hr, string $reason): void
    {
        $this->update([
            'status' => self::STATUS_REJECTED,
            'hr_id' => $hr->id,
            'hr_acted_at' => now(),
            'rejection_reason' => $reason,
        ]);
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    public function scopeForYear(Builder $query, int $year): Builder
    {
        return $query->whereYear('start_date', $year);
    }
}
