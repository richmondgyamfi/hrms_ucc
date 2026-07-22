<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A manual movement of a staff member's leave balance, kept permanently for reporting.
 */
class LeaveAdjustment extends Model
{
    /** @use HasFactory<\Database\Factories\LeaveAdjustmentFactory> */
    use HasFactory;

    /** Unused days brought into a year. HR only, and only against an official letter. */
    public const TYPE_CARRY_OVER = 'carry_over';

    /** Days taken beyond entitlement. Raised by a HOD, applied only once HR approves. */
    public const TYPE_EXCESS_DEDUCTION = 'excess_deduction';

    public const STATUS_PENDING_HR = 'pending_hr';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'staff_id',
        'leave_type_id',
        'year',
        'days',
        'type',
        'status',
        'reference',
        'reason',
        'requested_by',
        'decided_by',
        'decided_at',
        'decision_note',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'days' => 'integer',
            'decided_at' => 'datetime',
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

    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function decidedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'decided_by');
    }

    /** Only approved adjustments move a balance. */
    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PENDING_HR);
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING_HR;
    }

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function typeLabel(): string
    {
        return match ($this->type) {
            self::TYPE_CARRY_OVER => 'Carry-over',
            self::TYPE_EXCESS_DEDUCTION => 'Excess days deduction',
            default => ucfirst(str_replace('_', ' ', $this->type)),
        };
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING_HR => 'Awaiting HR',
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_REJECTED => 'Rejected',
            default => ucfirst($this->status),
        };
    }

    /**
     * The signed day total applied to a balance: credits from carry-overs, debits from approved
     * excess deductions.
     */
    public static function netDaysFor(int $staffId, int $leaveTypeId, int $year): int
    {
        return (int) self::query()
            ->approved()
            ->where('staff_id', $staffId)
            ->where('leave_type_id', $leaveTypeId)
            ->where('year', $year)
            ->sum('days');
    }

    public function approve(User $actor, ?string $note = null): void
    {
        $this->update([
            'status' => self::STATUS_APPROVED,
            'decided_by' => $actor->id,
            'decided_at' => now(),
            'decision_note' => $note,
        ]);
    }

    public function reject(User $actor, string $note): void
    {
        $this->update([
            'status' => self::STATUS_REJECTED,
            'decided_by' => $actor->id,
            'decided_at' => now(),
            'decision_note' => $note,
        ]);
    }
}
