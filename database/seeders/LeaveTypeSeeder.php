<?php

namespace Database\Seeders;

use App\Models\LeaveType;
use Illuminate\Database\Seeder;

class LeaveTypeSeeder extends Seeder
{
    /**
     * Default leave types and their fixed annual entitlements.
     * NOTE: entitlement day counts are placeholder defaults pending confirmation of UCC policy.
     * "Study Leave" is intentionally omitted here as it is handled by the dedicated Study Leave module.
     *
     * @var array<int, array{name: string, slug: string, days: int}>
     */
    private array $types = [
        ['name' => 'Annual Leave', 'slug' => 'annual', 'days' => 22],
        ['name' => 'Sick Leave', 'slug' => 'sick', 'days' => 12],
        ['name' => 'Maternity Leave', 'slug' => 'maternity', 'days' => 84],
        ['name' => 'Compassionate Leave', 'slug' => 'compassionate', 'days' => 7],
        ['name' => 'Special Leave', 'slug' => 'special', 'days' => 7],
    ];

    public function run(): void
    {
        foreach ($this->types as $type) {
            LeaveType::updateOrCreate(
                ['slug' => $type['slug']],
                ['name' => $type['name'], 'annual_entitlement_days' => $type['days'], 'active' => true],
            );
        }
    }
}
