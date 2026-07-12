<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AddStaffTest extends TestCase
{
    use RefreshDatabase;

    public function test_add_staff_page_loads(): void
    {
        $response = $this->get('/addstaff');

        $response->assertOk();
        $response->assertSee('Add Staff');
    }

    public function test_can_create_staff_account(): void
    {
        $this->post('/addstaff', [
            'staff_no' => 'STAFF001',
            'role' => '7',
            'fname' => 'Jane',
            'lname' => 'Doe',
            'email' => 'jane@example.com',
            'username' => 'janedoe',
            'phone' => '+254700000000',
            'department' => 'HR',
            'position' => 'Officer',
            'employment_type' => 'Permanent',
            'hire_date' => '2025-01-15',
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'jane@example.com',
            'username' => 'janedoe',
            'staff_no' => 'STAFF001',
            'role' => '7',
        ]);

        $user = User::where('email', 'jane@example.com')->first();

        $this->assertDatabaseHas('staff', [
            'user_id' => $user->id,
            'staff_no' => 'STAFF001',
            'fname' => 'Jane',
            'lname' => 'Doe',
            'department' => 'HR',
            'position' => 'Officer',
            'employment_type' => 'Permanent',
        ]);
    }

    public function test_validation_requires_required_fields(): void
    {
        $response = $this->post('/addstaff', []);

        $response->assertSessionHasErrors(['staff_no', 'role', 'fname', 'lname', 'email', 'username']);
    }
}
