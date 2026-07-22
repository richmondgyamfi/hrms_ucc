<?php

namespace App\Models;

use App\Models\Concerns\ApprovalWorkflow;
use App\Models\Concerns\ReturnableToApplicant;
use App\Models\Concerns\RoutedApproval;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A request to renew a fixed-term contract. The chain is resolved from the applicant's place in
 * the org tree at submission (see RoutedApproval), not from a fixed list of stages.
 */
class ContractRenewal extends Model
{
    /** @use HasFactory<\Database\Factories\ContractRenewalFactory> */
    use ApprovalWorkflow, HasFactory, ReturnableToApplicant, RoutedApproval {
        RoutedApproval::approveCurrentStage insteadof ApprovalWorkflow;
        RoutedApproval::reject insteadof ApprovalWorkflow;
    }

    /**
     * Every stage a renewal can sit at. The chain an individual applicant gets is derived from
     * the tree and is usually shorter; this exists so the "already in progress" check cannot
     * miss a stage — including one HR has inserted, such as the Registrar.
     *
     * @var array<int, string>
     */
    public const ALL_STAGES = ['hod', 'dean', 'director', 'provost', 'registrar', 'hr'];

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_RETURNED = 'returned';

    protected $fillable = [
        'staff_id',
        'contract_id',
        'academic',
        'requested_term_years',
        'justification',
        'status',
        'stage_before_return',
        'decided_at',
    ];

    protected function casts(): array
    {
        return [
            'academic' => 'boolean',
            'requested_term_years' => 'integer',
            'decided_at' => 'datetime',
        ];
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }

    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class);
    }

    public function actions(): HasMany
    {
        return $this->hasMany(ContractRenewalAction::class)->latest();
    }

    /**
     * The key HR's route rules and delegations are scoped by for this module.
     */
    public function routingModule(): string
    {
        return ApprovalRouteRule::MODULE_CONTRACT;
    }

    /**
     * Statuses that mean the renewal is still moving through the workflow.
     *
     * @return array<int, string>
     */
    public static function openStatuses(): array
    {
        return array_merge(
            array_map(fn (string $stage) => self::statusForStage($stage), self::ALL_STAGES),
            [self::STATUS_RETURNED],
        );
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->whereIn('status', self::openStatuses());
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_REJECTED => 'Rejected',
            self::STATUS_RETURNED => 'Returned to applicant',
            default => 'Pending '.ApprovalStep::stageLabel((string) $this->currentStage()),
        };
    }

    /**
     * On final approval, mark the current contract renewed and log the next contract period.
     */
    protected function afterFinalApproval(User $actor): void
    {
        $contract = $this->contract;
        $newStart = $contract->end_date->copy();
        $newEnd = $contract->end_date->copy()->addYears($this->requested_term_years);

        $contract->update(['status' => Contract::STATUS_RENEWED]);

        $this->staff->contracts()->create([
            'start_date' => $newStart,
            'end_date' => $newEnd,
            'term_years' => $this->requested_term_years,
            'status' => Contract::STATUS_ACTIVE,
        ]);
    }
}
