<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Ward extends Model
{
    /** @use HasFactory<\Database\Factories\WardFactory> */
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_VERIFIED = 'verified';

    public const STATUS_REJECTED = 'rejected';

    public const RELATIONSHIP_SPOUSE = 'spouse';

    public const RELATIONSHIP_CHILD = 'child';

    public const RELATIONSHIP_WARD = 'legal_ward';

    public const RELATIONSHIP_PARENT = 'parent';

    /** @var array<int, string> */
    public const RELATIONSHIPS = [
        self::RELATIONSHIP_CHILD,
        self::RELATIONSHIP_SPOUSE,
        self::RELATIONSHIP_WARD,
        self::RELATIONSHIP_PARENT,
    ];

    /** @var array<int, string> */
    public const GENDERS = ['male', 'female', 'other'];

    protected $fillable = [
        'staff_id',
        'full_name',
        'dependant_no',
        'date_of_birth',
        'relationship',
        'gender',
        'health_notes',
        'document_path',
        'status',
        'verified_by',
        'verified_at',
        'rejection_reason',
        'deceased_on',
        'deceased_recorded_by',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'verified_at' => 'datetime',
            'deceased_on' => 'date',
        ];
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isVerified(): bool
    {
        return $this->status === self::STATUS_VERIFIED;
    }

    public function isRejected(): bool
    {
        return $this->status === self::STATUS_REJECTED;
    }

    public function isDeceased(): bool
    {
        return $this->deceased_on !== null;
    }

    public function deceasedRecordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deceased_recorded_by');
    }

    /**
     * Whether a chit may be printed for this dependant: their registration has been verified and
     * they are still living.
     */
    public function canPrintChit(): bool
    {
        return $this->isVerified() && ! $this->isDeceased();
    }

    /**
     * Record a death. The dependant keeps their number and history, but stops counting towards
     * the caps, so the staff member may register a replacement.
     */
    public function markDeceased(User $recorder, string $date): void
    {
        $this->update([
            'deceased_on' => $date,
            'deceased_recorded_by' => $recorder->id,
        ]);
    }

    /**
     * Dependants that count towards a cap: registered, not rejected, and still living.
     */
    public function scopeCounted(Builder $query): Builder
    {
        return $query->where('status', '!=', self::STATUS_REJECTED)->whereNull('deceased_on');
    }

    public function getAgeAttribute(): int
    {
        return (int) $this->date_of_birth->diffInYears(Carbon::now());
    }

    public function relationshipLabel(): string
    {
        return ucwords(str_replace('_', ' ', (string) $this->relationship));
    }

    public function statusLabel(): string
    {
        if ($this->isDeceased()) {
            return 'Deceased';
        }

        return match ($this->status) {
            self::STATUS_PENDING => 'Pending verification',
            self::STATUS_VERIFIED => 'Verified (benefit-eligible)',
            self::STATUS_REJECTED => 'Rejected',
            default => ucfirst($this->status),
        };
    }

    public function verify(User $verifier): void
    {
        $this->update([
            'status' => self::STATUS_VERIFIED,
            'verified_by' => $verifier->id,
            'verified_at' => now(),
            'rejection_reason' => null,
        ]);
    }

    /**
     * A rejected registration is not a dependant, so it releases its number for the next one
     * rather than leaving a mistyped attempt holding "A" forever.
     */
    public function reject(User $verifier, string $reason): void
    {
        $this->update([
            'status' => self::STATUS_REJECTED,
            'dependant_no' => null,
            'verified_by' => $verifier->id,
            'verified_at' => now(),
            'rejection_reason' => $reason,
        ]);
    }
}
