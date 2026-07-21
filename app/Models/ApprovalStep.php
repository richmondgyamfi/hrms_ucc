<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * One resolved step of an application's approval chain, snapshotted at submission.
 */
class ApprovalStep extends Model
{
    /** Further down the chain, not yet reached. */
    public const STATUS_WAITING = 'waiting';

    /** The step the chain is currently sitting on — exactly one per live application. */
    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'position',
        'stage',
        'approver_user_id',
        'department_id',
        'status',
        'acted_by_user_id',
        'acted_at',
        'comment',
    ];

    protected function casts(): array
    {
        return [
            'position' => 'integer',
            'acted_at' => 'datetime',
        ];
    }

    public function approvable(): MorphTo
    {
        return $this->morphTo();
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approver_user_id');
    }

    public function actedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'acted_by_user_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * The display name of a stage slug, shared by every routed module.
     */
    public static function stageLabel(string $stage): string
    {
        return match ($stage) {
            'hod' => 'HOD',
            'dean' => 'Dean',
            'provost' => 'Provost',
            'director' => 'Director',
            'registrar' => 'Registrar',
            'provc' => 'Pro-VC',
            'hr' => 'HR',
            'finance' => 'Finance',
            default => ucfirst($stage),
        };
    }

    public function label(): string
    {
        return self::stageLabel($this->stage);
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Only the step the chain is sitting on. Later steps are `waiting`, so this never matches
     * an approver further down the chain whose turn has not come.
     */
    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    /**
     * Steps the given user may act on: those pinned to them, those pinned to a principal who
     * has delegated to them, and role-wide steps (no named approver) matching a role held
     * either by them or by one of their principals.
     *
     * That last part is what lets a sub-approver reach the role-wide stages — HR and Finance
     * name nobody, so without inheriting their principal's role a delegate could never act on
     * the very stages those principals own.
     */
    public function scopeActionableBy(Builder $query, User $user, ?string $module = null): Builder
    {
        $principalIds = ApproverDelegate::principalIdsFor($user, $module);
        $userIds = array_merge([$user->id], $principalIds);

        $roleSlugs = array_values(array_unique(array_merge(
            $user->roleSlugs(),
            User::roleSlugsForAny($principalIds),
        )));

        return $query->where(function (Builder $q) use ($userIds, $roleSlugs) {
            $q->whereIn('approver_user_id', $userIds)
                ->orWhere(function (Builder $roleWide) use ($roleSlugs) {
                    $roleWide->whereNull('approver_user_id')->whereIn('stage', $roleSlugs);
                });
        });
    }
}
