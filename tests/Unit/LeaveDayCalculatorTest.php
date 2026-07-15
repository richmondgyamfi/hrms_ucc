<?php

namespace Tests\Unit;

use App\Services\LeaveDayCalculator;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\TestCase;

class LeaveDayCalculatorTest extends TestCase
{
    private LeaveDayCalculator $calculator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->calculator = new LeaveDayCalculator;
    }

    public function test_senior_member_leave_counts_calendar_days_including_weekends(): void
    {
        // Mon 2025-06-02 to Sun 2025-06-08 = 7 calendar days.
        $days = $this->calculator->countDays(
            Carbon::parse('2025-06-02'),
            Carbon::parse('2025-06-08'),
            'SM',
        );

        $this->assertSame(7, $days);
    }

    public function test_senior_staff_leave_excludes_weekends(): void
    {
        // Mon 2025-06-02 to Sun 2025-06-08 spans one weekend = 5 working days.
        $days = $this->calculator->countDays(
            Carbon::parse('2025-06-02'),
            Carbon::parse('2025-06-08'),
            'SS',
        );

        $this->assertSame(5, $days);
    }

    public function test_junior_staff_leave_excludes_weekends(): void
    {
        $days = $this->calculator->countDays(
            Carbon::parse('2025-06-02'),
            Carbon::parse('2025-06-08'),
            'JS',
        );

        $this->assertSame(5, $days);
    }

    public function test_single_working_day_counts_as_one(): void
    {
        $days = $this->calculator->countDays(
            Carbon::parse('2025-06-03'),
            Carbon::parse('2025-06-03'),
            'SS',
        );

        $this->assertSame(1, $days);
    }

    public function test_weekend_only_range_is_zero_working_days_for_junior_staff(): void
    {
        // Sat + Sun.
        $days = $this->calculator->countDays(
            Carbon::parse('2025-06-07'),
            Carbon::parse('2025-06-08'),
            'JS',
        );

        $this->assertSame(0, $days);
    }

    public function test_end_before_start_returns_zero(): void
    {
        $days = $this->calculator->countDays(
            Carbon::parse('2025-06-10'),
            Carbon::parse('2025-06-01'),
            'SM',
        );

        $this->assertSame(0, $days);
    }

    public function test_unknown_group_defaults_to_working_days(): void
    {
        $days = $this->calculator->countDays(
            Carbon::parse('2025-06-02'),
            Carbon::parse('2025-06-08'),
            null,
        );

        $this->assertSame(5, $days);
    }
}
