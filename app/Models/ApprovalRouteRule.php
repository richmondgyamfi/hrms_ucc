<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * An HR override of the chain derived from the org tree.
 */
class ApprovalRouteRule extends Model
{
    /** @use HasFactory<\Database\Factories\ApprovalRouteRuleFactory> */
    use HasFactory;

    /** The assigned approver acts instead of the head derived from the tree. */
    public const MODE_REPLACE = 'replace';

    /** The assigned approver acts before the anchor stage's normal holder. */
    public const MODE_INSERT_BEFORE = 'insert_before';

    /** The anchor stage's normal holder acts first, then the assigned approver. */
    public const MODE_INSERT_AFTER = 'insert_after';

    public const MODES = [
        self::MODE_REPLACE,
        self::MODE_INSERT_BEFORE,
        self::MODE_INSERT_AFTER,
    ];

    public const MODULE_LEAVE = 'leave';

    public const MODULE_PROMOTION = 'promotion';

    public const MODULE_CLAIM = 'claim';

    public const MODULE_STUDY_LEAVE = 'studyleave';

    public const MODULE_CONTRACT = 'contract';

    public const MODULES = [
        self::MODULE_LEAVE,
        self::MODULE_PROMOTION,
        self::MODULE_CLAIM,
        self::MODULE_STUDY_LEAVE,
        self::MODULE_CONTRACT,
    ];

    protected $fillable = [
        'module',
        'department_id',
        'job_position_id',
        'stage',
        'approver_user_id',
        'mode',
        'anchor_stage',
        'active',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function jobPosition(): BelongsTo
    {
        return $this->belongsTo(JobPosition::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approver_user_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('active', true);
    }

    /**
     * How narrowly this rule is scoped. Higher wins when several rules match, so that a rule
     * naming both a department and a job position beats one naming only a department.
     */
    public function specificity(): int
    {
        return ($this->department_id !== null ? 2 : 0) + ($this->job_position_id !== null ? 1 : 0);
    }

    public function isInsert(): bool
    {
        return in_array($this->mode, [self::MODE_INSERT_BEFORE, self::MODE_INSERT_AFTER], true);
    }

    public function modeLabel(): string
    {
        return match ($this->mode) {
            self::MODE_REPLACE => 'Replaces the usual approver',
            self::MODE_INSERT_BEFORE => 'Approves before '.($this->anchor_stage ?? 'anchor'),
            self::MODE_INSERT_AFTER => 'Approves after '.($this->anchor_stage ?? 'anchor'),
            default => $this->mode,
        };
    }

    /**
     * Rules that could apply to a staff member's application for a module. A rule scoped to
     * any unit above the applicant counts, so scoping one to a faculty covers every department
     * beneath it. Ordering by precedence is the caller's job, since it depends on where in the
     * applicant's ancestry each rule's unit sits.
     *
     * @param  array<int, int>  $departmentIds  the applicant's unit and its ancestors
     * @return \Illuminate\Database\Eloquent\Collection<int, ApprovalRouteRule>
     */
    public static function matching(string $module, array $departmentIds, ?int $jobPositionId): \Illuminate\Database\Eloquent\Collection
    {
        return self::query()
            ->active()
            ->where('module', $module)
            ->where(fn (Builder $q) => $q->whereNull('department_id')->orWhereIn('department_id', $departmentIds))
            ->where(fn (Builder $q) => $q->whereNull('job_position_id')->orWhere('job_position_id', $jobPositionId))
            ->get();
    }
}
