<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Appraisal extends Model
{
    /** @use HasFactory<\Database\Factories\AppraisalFactory> */
    use HasFactory;

    public const STATUS_SELF = 'self_assessment';

    public const STATUS_SUPERVISOR = 'supervisor_review';

    public const STATUS_STAFF_COMMENT = 'staff_comment';

    public const STATUS_COMPLETED = 'completed';

    protected $fillable = [
        'appraisal_cycle_id',
        'staff_id',
        'supervisor_id',
        'status',
        'self_overall_comment',
        'supervisor_comment',
        'staff_final_comment',
        'self_score',
        'supervisor_score',
        'final_score',
        'submitted_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'self_score' => 'decimal:2',
            'supervisor_score' => 'decimal:2',
            'final_score' => 'decimal:2',
            'submitted_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function cycle(): BelongsTo
    {
        return $this->belongsTo(AppraisalCycle::class, 'appraisal_cycle_id');
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }

    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    public function goals(): HasMany
    {
        return $this->hasMany(AppraisalGoal::class);
    }

    public function competencyRatings(): HasMany
    {
        return $this->hasMany(AppraisalCompetencyRating::class);
    }

    public function isSelfAssessment(): bool
    {
        return $this->status === self::STATUS_SELF;
    }

    public function isSupervisorReview(): bool
    {
        return $this->status === self::STATUS_SUPERVISOR;
    }

    public function isStaffComment(): bool
    {
        return $this->status === self::STATUS_STAFF_COMMENT;
    }

    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_SELF => 'Self-assessment',
            self::STATUS_SUPERVISOR => 'Supervisor review',
            self::STATUS_STAFF_COMMENT => 'Awaiting staff comment',
            self::STATUS_COMPLETED => 'Completed',
            default => ucfirst(str_replace('_', ' ', $this->status)),
        };
    }

    /**
     * Weighted goal score (out of 5) for a rating field, or null if nothing is rated.
     */
    private function goalScore(string $field): ?float
    {
        $rated = $this->goals->filter(fn (AppraisalGoal $g) => $g->{$field} !== null);

        if ($rated->isEmpty()) {
            return null;
        }

        $totalWeight = $rated->sum('weight');

        if ($totalWeight > 0) {
            return $rated->sum(fn (AppraisalGoal $g) => $g->weight * $g->{$field}) / $totalWeight;
        }

        return $rated->avg($field);
    }

    private function competencyScore(string $field): ?float
    {
        $rated = $this->competencyRatings->filter(fn (AppraisalCompetencyRating $r) => $r->{$field} !== null);

        return $rated->isEmpty() ? null : $rated->avg($field);
    }

    /**
     * Overall score (out of 5) blending goals and competencies for the given rating field.
     */
    public function computeScore(string $field): ?float
    {
        $parts = array_filter([$this->goalScore($field), $this->competencyScore($field)], fn ($v) => $v !== null);

        if ($parts === []) {
            return null;
        }

        return round(array_sum($parts) / count($parts), 2);
    }

    public function submitSelf(): void
    {
        $this->update([
            'self_score' => $this->computeScore('self_rating'),
            'status' => self::STATUS_SUPERVISOR,
            'submitted_at' => now(),
        ]);
    }

    public function submitSupervisorReview(User $supervisor, ?string $comment): void
    {
        $supervisorScore = $this->computeScore('supervisor_rating');

        $this->update([
            'supervisor_id' => $supervisor->id,
            'supervisor_comment' => $comment,
            'supervisor_score' => $supervisorScore,
            'final_score' => $supervisorScore,
            'status' => self::STATUS_STAFF_COMMENT,
        ]);
    }

    public function submitStaffComment(?string $comment): void
    {
        $this->update([
            'staff_final_comment' => $comment,
            'status' => self::STATUS_COMPLETED,
            'completed_at' => now(),
        ]);
    }
}
