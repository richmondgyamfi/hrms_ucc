<?php

namespace Database\Seeders;

use App\Models\JobPosition;
use Illuminate\Database\Seeder;

class JobPositionSeeder extends Seeder
{
    /**
     * A starter set of positions spanning the three staff groups (JS/SS/SM).
     *
     * @var array<int, array{title: string, type: string, staff_group: string}>
     */
    private array $positions = [
        ['title' => 'Professor', 'type' => 'ACADEMIC', 'staff_group' => 'SM'],
        ['title' => 'Senior Lecturer', 'type' => 'ACADEMIC', 'staff_group' => 'SM'],
        ['title' => 'Lecturer', 'type' => 'ACADEMIC', 'staff_group' => 'SM'],
        ['title' => 'Registrar', 'type' => 'NON-ACADEMIC', 'staff_group' => 'SM'],
        ['title' => 'Accountant', 'type' => 'NON-ACADEMIC', 'staff_group' => 'SS'],
        ['title' => 'Senior Administrative Assistant', 'type' => 'NON-ACADEMIC', 'staff_group' => 'SS'],
        ['title' => 'Administrative Assistant', 'type' => 'NON-ACADEMIC', 'staff_group' => 'SS'],
        ['title' => 'Clerk', 'type' => 'NON-ACADEMIC', 'staff_group' => 'JS'],
        ['title' => 'Driver', 'type' => 'NON-ACADEMIC', 'staff_group' => 'JS'],
        ['title' => 'Security Officer', 'type' => 'NON-ACADEMIC', 'staff_group' => 'JS'],
    ];

    public function run(): void
    {
        foreach ($this->positions as $position) {
            JobPosition::updateOrCreate(
                ['title' => $position['title'], 'type' => $position['type'], 'staff_group' => $position['staff_group']],
                [],
            );
        }
    }
}
