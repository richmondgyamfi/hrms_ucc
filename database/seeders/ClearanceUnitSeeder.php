<?php

namespace Database\Seeders;

use App\Models\ClearanceUnit;
use Illuminate\Database\Seeder;

class ClearanceUnitSeeder extends Seeder
{
    /**
     * @var array<int, array{name: string, slug: string, clearing_role: string}>
     */
    private array $units = [
        ['name' => 'Department', 'slug' => 'department', 'clearing_role' => 'hod'],
        ['name' => 'University Library', 'slug' => 'library', 'clearing_role' => 'library'],
        ['name' => 'Finance', 'slug' => 'finance', 'clearing_role' => 'finance'],
        ['name' => 'ICT Directorate', 'slug' => 'ict', 'clearing_role' => 'it'],
        ['name' => 'Estate / Works', 'slug' => 'estate', 'clearing_role' => 'estate'],
        ['name' => 'Human Resource', 'slug' => 'hr', 'clearing_role' => 'hr'],
    ];

    public function run(): void
    {
        foreach ($this->units as $unit) {
            ClearanceUnit::updateOrCreate(
                ['slug' => $unit['slug']],
                ['name' => $unit['name'], 'clearing_role' => $unit['clearing_role'], 'active' => true],
            );
        }
    }
}
