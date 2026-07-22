<?php

namespace App\Models;

use App\Models\Concerns\ApprovalWorkflow;
use App\Models\Concerns\RoutedApproval;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A part-time teaching claim. The chain is resolved from the claimant's place in the org tree
 * at submission (see RoutedApproval), and ends at Finance rather than HR, because it is Finance
 * approval that authorises payment.
 */
class PartTimeClaim extends Model
{
    /** @use HasFactory<\Database\Factories\PartTimeClaimFactory> */
    use ApprovalWorkflow, HasFactory, RoutedApproval {
        RoutedApproval::approveCurrentStage insteadof ApprovalWorkflow;
        RoutedApproval::reject insteadof ApprovalWorkflow;
    }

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
     * Claims end at Finance, not HR: it is Finance approval that authorises payment.
     */
    public function terminalStage(): string
    {
        return self::STAGE_FINANCE;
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
