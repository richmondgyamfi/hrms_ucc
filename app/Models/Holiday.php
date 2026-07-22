<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A public holiday. One flagged `deduct_from_leave` is not charged against leave, and is never
 * a resumption date.
 */
class Holiday extends Model
{
    /** @use HasFactory<\Database\Factories\HolidayFactory> */
    use HasFactory;

    public const CATEGORY_STATUTORY = 'statutory';

    public const CATEGORY_RELIGIOUS = 'religious';

    public const CATEGORY_UNIVERSITY = 'university';

    /** @var array<int, string> */
    public const CATEGORIES = [
        self::CATEGORY_STATUTORY,
        self::CATEGORY_RELIGIOUS,
        self::CATEGORY_UNIVERSITY,
    ];

    protected $fillable = [
        'name',
        'date',
        'category',
        'deduct_from_leave',
        'note',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'deduct_from_leave' => 'boolean',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** Holidays that come off staff leave days. */
    public function scopeDeductible(Builder $query): Builder
    {
        return $query->where('deduct_from_leave', true);
    }

    public function scopeForYear(Builder $query, int $year): Builder
    {
        return $query->whereYear('date', $year);
    }

    public function categoryLabel(): string
    {
        return ucfirst($this->category).' Holiday';
    }

    /**
     * The deductible holiday dates spanning a period, as Y-m-d strings for cheap lookup.
     *
     * Typed against CarbonInterface: the app casts dates to CarbonImmutable, so a concrete
     * Carbon hint would reject them.
     *
     * @return array<int, string>
     */
    public static function deductibleDatesBetween(CarbonInterface $start, CarbonInterface $end): array
    {
        return self::query()
            ->deductible()
            ->whereBetween('date', [$start->copy()->startOfDay(), $end->copy()->endOfDay()])
            ->pluck('date')
            ->map(fn (CarbonInterface $date) => $date->toDateString())
            ->all();
    }
}
