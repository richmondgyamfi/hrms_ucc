<?php

namespace App\Models;

use App\Models\Concerns\ApprovalWorkflow;
use App\Models\Concerns\ReturnableToApplicant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ContractRenewal extends Model
{
    /** @use HasFactory<\Database\Factories\ContractRenewalFactory> */
    use ApprovalWorkflow, HasFactory, ReturnableToApplicant;

    /** @var array<int, string> */
    public const ACADEMIC_CHAIN = ['hod', 'dean', 'provost', 'hr'];

    /** @var array<int, string> */
    public const NON_ACADEMIC_CHAIN = ['hod', 'director', 'registrar', 'hr'];

    /** @var array<int, string> */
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
     * @return array<int, string>
     */
    public function stageChain(): array
    {
        return $this->academic ? self::ACADEMIC_CHAIN : self::NON_ACADEMIC_CHAIN;
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'pending_hod' => 'Pending HOD',
            'pending_dean' => 'Pending Dean',
            'pending_director' => 'Pending Director',
            'pending_provost' => 'Pending Provost',
            'pending_registrar' => 'Pending Registrar',
            'pending_hr' => 'Pending HR',
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_REJECTED => 'Rejected',
            self::STATUS_RETURNED => 'Returned to applicant',
            default => ucfirst(str_replace('_', ' ', $this->status)),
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
