<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * The canonical roles used for authorization across the HRMS.
     *
     * @var array<int, array{name: string, slug: string}>
     */
    private array $roles = [
        ['name' => 'System Administrator', 'slug' => 'admin'],
        ['name' => 'Human Resource', 'slug' => 'hr'],
        ['name' => 'Head of Department', 'slug' => 'hod'],
        ['name' => 'Dean', 'slug' => 'dean'],
        ['name' => 'Director', 'slug' => 'director'],
        ['name' => 'Provost', 'slug' => 'provost'],
        ['name' => 'Pro-Vice-Chancellor', 'slug' => 'provc'],
        ['name' => 'Registrar', 'slug' => 'registrar'],
        ['name' => 'Management', 'slug' => 'management'],
        ['name' => 'Finance', 'slug' => 'finance'],
        ['name' => 'DAPQA', 'slug' => 'dapqa'],
        ['name' => 'IT Support', 'slug' => 'it'],
        ['name' => 'Procurement', 'slug' => 'procurement'],
        ['name' => 'Maintenance', 'slug' => 'maintenance'],
        ['name' => 'Library', 'slug' => 'library'],
        ['name' => 'Estate', 'slug' => 'estate'],
        ['name' => 'Staff', 'slug' => 'staff'],
    ];

    public function run(): void
    {
        foreach ($this->roles as $role) {
            Role::updateOrCreate(
                ['slug' => $role['slug']],
                ['name' => $role['name'], 'status' => true],
            );
        }
    }
}
