<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * How leave days are counted for a staff group. Senior Members have historically had weekends
 * counted against their leave and other groups have not; that is now HR's setting rather than a
 * rule buried in the day calculator.
 */
class LeaveGroupRule extends Model
{
    /** @var array<int, string> */
    public const STAFF_GROUPS = ['JS', 'SS', 'SM'];

    protected $fillable = [
        'staff_group',
        'counts_weekends',
    ];

    protected function casts(): array
    {
        return [
            'counts_weekends' => 'boolean',
        ];
    }

    /**
     * Whether the group has weekends charged against leave. Defaults to false for an unknown or
     * unconfigured group — the safer answer, since it never overcharges someone.
     */
    public static function countsWeekendsFor(?string $staffGroup): bool
    {
        if ($staffGroup === null) {
            return false;
        }

        return (bool) self::query()->where('staff_group', $staffGroup)->value('counts_weekends');
    }

    public static function groupLabel(string $staffGroup): string
    {
        return match ($staffGroup) {
            'SM' => 'Senior Members',
            'SS' => 'Senior Staff',
            'JS' => 'Junior Staff',
            default => $staffGroup,
        };
    }
}
