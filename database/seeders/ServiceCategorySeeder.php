<?php

namespace Database\Seeders;

use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;

class ServiceCategorySeeder extends Seeder
{
    /**
     * @var array<int, array{name: string, slug: string, handler_role: string}>
     */
    private array $categories = [
        ['name' => 'IT Support', 'slug' => 'it-support', 'handler_role' => 'it'],
        ['name' => 'Procurement', 'slug' => 'procurement', 'handler_role' => 'procurement'],
        ['name' => 'Maintenance', 'slug' => 'maintenance', 'handler_role' => 'maintenance'],
        ['name' => 'HR Services', 'slug' => 'hr-services', 'handler_role' => 'hr'],
    ];

    public function run(): void
    {
        foreach ($this->categories as $category) {
            ServiceCategory::updateOrCreate(
                ['slug' => $category['slug']],
                ['name' => $category['name'], 'handler_role' => $category['handler_role'], 'active' => true],
            );
        }
    }
}
