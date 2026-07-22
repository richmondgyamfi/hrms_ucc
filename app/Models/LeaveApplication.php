<?php

namespace App\Models;

use App\Models\Concerns\ApprovalWorkflow;
use App\Models\Concerns\RoutedApproval;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LeaveApplication extends Model
{
    /** @use HasFactory<\Database\Factories\LeaveApplicationFactory> */
    use ApprovalWorkflow, HasFactory, RoutedApproval {
        RoutedApproval::approveCurrentStage insteadof ApprovalWorkflow;
        RoutedApproval::reject insteadof ApprovalWorkflow;
        RoutedApproval::reject as private rejectRoutedStage;
    }

    public const STATUS_PENDING_HOD = 'pending_hod';

    public const STATUS_PENDING_HR = 'pending_hr';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'staff_id',
        'leave_type_id',
        'start_date',
        'end_date',
        'resumption_date',
        'days',
        'reason',
        'status',
        'decided_at',
        'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'resumption_date' => 'date',
            'days' => 'integer',
            'decided_at' => 'datetime',
        ];
    }

    /**
     * The key HR's route rules and delegations are scoped by for this module.
     */
    public function routingModule(): string
    {
        return ApprovalRouteRule::MODULE_LEAVE;
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }

    public function leaveType(): BelongsTo
    {
        return $this->belongsTo(LeaveType::class);
    }

    public function actions(): HasMany
    {
        return $this->hasMany(LeaveAction::class);
    }

    /**
     * A human-friendly label for the current status. Stages beyond the fixed two are named
     * from the chain, since which of them appears depends on where the applicant sits.
     */
    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_REJECTED => 'Rejected',
            default => 'Pending '.self::stageLabel((string) $this->currentStage()),
        };
    }

    /**
     * The display name of a stage slug.
     */
    public static function stageLabel(string $stage): string
    {
        return ApprovalStep::stageLabel($stage);
    }

    /**
     * Leave keeps the latest rejection reason on the row so the applicant's own list can show
     * it without reading the action log.
     */
    public function reject(User $actor, string $comment): void
    {
        $this->rejectRoutedStage($actor, $comment);

        $this->update(['rejection_reason' => $comment]);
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
