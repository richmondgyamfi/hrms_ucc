<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A sub-approver: acts with the same authority as their principal, on the same queue.
 */
class ApproverDelegate extends Model
{
    /** @use HasFactory<\Database\Factories\ApproverDelegateFactory> */
    use HasFactory;

    protected $fillable = [
        'principal_user_id',
        'delegate_user_id',
        'module',
        'active',
    ];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
        ];
    }

    public function principal(): BelongsTo
    {
        return $this->belongsTo(User::class, 'principal_user_id');
    }

    public function delegate(): BelongsTo
    {
        return $this->belongsTo(User::class, 'delegate_user_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('active', true);
    }

    /**
     * Whether the delegation covers the given module (a null module covers all of them).
     */
    public function scopeForModule(Builder $query, ?string $module): Builder
    {
        return $query->where(function (Builder $q) use ($module) {
            $q->whereNull('module');

            if ($module !== null) {
                $q->orWhere('module', $module);
            }
        });
    }

    /**
     * The users whose queues the given user can act on as a sub-approver.
     *
     * @return array<int, int>
     */
    public static function principalIdsFor(User $user, ?string $module = null): array
    {
        return self::query()
            ->active()
            ->forModule($module)
            ->where('delegate_user_id', $user->id)
            ->pluck('principal_user_id')
            ->unique()
            ->values()
            ->all();
    }
}
