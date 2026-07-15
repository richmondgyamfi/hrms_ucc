<?php

namespace Database\Seeders;

use App\Models\AppraisalCompetency;
use App\Models\AppraisalCycle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class AppraisalSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Teaching', 'Research', 'Service', 'Teamwork', 'Communication'] as $competency) {
            AppraisalCompetency::firstOrCreate(['name' => $competency], ['active' => true]);
        }

        AppraisalCycle::firstOrCreate(
            ['period' => '2025/2026'],
            [
                'name' => 'Annual Appraisal 2025/2026',
                'starts_on' => Carbon::create(2025, 9, 1),
                'ends_on' => Carbon::create(2026, 8, 31),
                'open' => true,
            ],
        );
    }
}
