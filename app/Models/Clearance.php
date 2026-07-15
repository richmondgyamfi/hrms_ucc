<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Clearance extends Model
{
    /** @use HasFactory<\Database\Factories\ClearanceFactory> */
    use HasFactory;

    public const STATUS_IN_PROGRESS = 'in_progress';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_CANCELLED = 'cancelled';

    /** @var array<int, string> */
    public const TYPES = ['resignation', 'transfer', 'retirement', 'end_of_contract'];

    protected $fillable = [
        'staff_id',
        'type',
        'reason',
        'forwarding_address',
        'status',
        'certificate_no',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'completed_at' => 'datetime',
        ];
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(ClearanceItem::class);
    }

    public function typeLabel(): string
    {
        return match ($this->type) {
            'resignation' => 'Resignation',
            'transfer' => 'Transfer',
            'retirement' => 'Retirement',
            'end_of_contract' => 'End of Contract',
            default => ucfirst(str_replace('_', ' ', (string) $this->type)),
        };
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_IN_PROGRESS => 'In progress',
            self::STATUS_COMPLETED => 'Completed',
            self::STATUS_CANCELLED => 'Cancelled',
            default => ucfirst($this->status),
        };
    }

    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    /**
     * Create one clearance item per active unit.
     */
    public function seedItems(): void
    {
        ClearanceUnit::where('active', true)->orderBy('id')->get()->each(function (ClearanceUnit $unit): void {
            $this->items()->firstOrCreate(
                ['clearance_unit_id' => $unit->id],
                ['status' => ClearanceItem::STATUS_PENDING],
            );
        });
    }

    public function clearItem(ClearanceItem $item, User $actor, ?string $note = null): void
    {
        $item->update([
            'status' => ClearanceItem::STATUS_CLEARED,
            'note' => $note,
            'acted_by' => $actor->id,
            'acted_at' => now(),
        ]);

        $this->completeIfFullyCleared();
    }

    public function flagItem(ClearanceItem $item, User $actor, string $note): void
    {
        $item->update([
            'status' => ClearanceItem::STATUS_FLAGGED,
            'note' => $note,
            'acted_by' => $actor->id,
            'acted_at' => now(),
        ]);
    }

    /**
     * When every item is cleared, complete the clearance and issue a certificate number.
     */
    private function completeIfFullyCleared(): void
    {
        if ($this->status !== self::STATUS_IN_PROGRESS) {
            return;
        }

        $allCleared = $this->items()->where('status', '!=', ClearanceItem::STATUS_CLEARED)->doesntExist();

        if ($allCleared) {
            $this->update([
                'status' => self::STATUS_COMPLETED,
                'certificate_no' => self::generateCertificateNo(),
                'completed_at' => now(),
            ]);
        }
    }

    public static function generateCertificateNo(): string
    {
        do {
            $candidate = 'UCC-CLR-'.now()->format('Y').'-'.strtoupper(Str::random(6));
        } while (self::where('certificate_no', $candidate)->exists());

        return $candidate;
    }
}
