<?php

namespace App\Models;

use App\Models\Concerns\ApprovalWorkflow;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PartTimeClaim extends Model
{
    /** @use HasFactory<\Database\Factories\PartTimeClaimFactory> */
    use ApprovalWorkflow, HasFactory;

    /**
     * Fixed approval chain. A stage slug doubles as the role slug allowed to action it.
     *
     * @var array<int, string>
     */
    public const STAGES = ['hod', 'dean', 'provost', 'finance'];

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
     * @return array<int, string>
     */
    public function stageChain(): array
    {
        return self::STAGES;
    }

    public function isPaid(): bool
    {
        return $this->status === self::STATUS_PAID;
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'pending_hod' => 'Pending HOD',
            'pending_dean' => 'Pending Dean/Director',
            'pending_provost' => 'Pending Provost/Registrar',
            'pending_finance' => 'Pending Finance',
            self::STATUS_PAID => 'Paid',
            self::STATUS_REJECTED => 'Rejected',
            default => ucfirst($this->status),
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
