<?php

namespace App\Models;

use App\Models\Concerns\ApprovalWorkflow;
use App\Models\Concerns\RoutedApproval;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A part-time teaching claim. The heads are resolved from the claimant's place in the org tree
 * at submission (see RoutedApproval); the Pro-Vice-Chancellor and Finance then close every chain,
 * since neither heads a node and so neither can be found in the claimant's ancestry.
 *
 * Academic:     HOD -> Dean -> Provost -> Pro-VC -> Finance
 * Non-academic: HOD -> Director        -> Pro-VC -> Finance
 */
class PartTimeClaim extends Model
{
    /** @use HasFactory<\Database\Factories\PartTimeClaimFactory> */
    use ApprovalWorkflow, HasFactory, RoutedApproval {
        RoutedApproval::approveCurrentStage insteadof ApprovalWorkflow;
        RoutedApproval::reject insteadof ApprovalWorkflow;
    }

    /** The Pro-Vice-Chancellor, who clears a claim for payment. */
    public const STAGE_PROVC = 'provc';

    /** The stage that authorises payment, and so the stage every claim chain ends on. */
    public const STAGE_FINANCE = 'finance';

    public const STATUS_PAID = 'paid';

    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'staff_id',
        'title',
        'period',
        'department',
        'total_amount',
        'status',
        'paid_by',
        'paid_at',
        'decided_at',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'paid_at' => 'datetime',
            'decided_at' => 'datetime',
        ];
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(PartTimeClaimItem::class);
    }

    public function actions(): HasMany
    {
        return $this->hasMany(PartTimeClaimAction::class)->latest();
    }

    public function paidBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'paid_by');
    }

    /**
     * The key HR's route rules and delegations are scoped by for this module.
     */
    public function routingModule(): string
    {
        return ApprovalRouteRule::MODULE_CLAIM;
    }

    /**
     * A claim clears the Pro-Vice-Chancellor before Finance, and never reaches HR: it is Finance
     * approval that authorises payment, so Finance closes the chain.
     *
     * @return array<int, string>
     */
    public function terminalStages(): array
    {
        return [self::STAGE_PROVC, self::STAGE_FINANCE];
    }

    public function isPaid(): bool
    {
        return $this->status === self::STATUS_PAID;
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_PAID => 'Paid',
            self::STATUS_REJECTED => 'Rejected',
            default => 'Pending '.ApprovalStep::stageLabel((string) $this->currentStage()),
        };
    }

    public function recalculateTotal(): void
    {
        $this->update(['total_amount' => $this->items()->sum('amount')]);
    }

    /**
     * Finance approval of the final stage authorises payment.
     */
    protected function finalizeApproval(User $actor): void
    {
        $this->update([
            'status' => self::STATUS_PAID,
            'paid_by' => $actor->id,
            'paid_at' => now(),
            'decided_at' => now(),
        ]);
    }
}
