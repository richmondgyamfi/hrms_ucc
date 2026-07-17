<?php

namespace Tests\Feature;

use App\Mail\StaffCredentialsMail;
use App\Models\JobPosition;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AddStaffTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(\Database\Seeders\RoleSeeder::class);
    }

    public function test_staff_management_page_loads(): void
    {
        $response = $this->get('/staffmanagement');

        $response->assertOk();
        $response->assertSee('Staff Management');
    }

    public function test_creating_staff_also_creates_login_account_and_emails_credentials(): void
    {
        Mail::fake();

        $unit = \App\Models\Department::factory()->department()->create(['name' => 'HR']);

        $response = $this->post('/staffmanagement', [
            'staff_no' => 'STAFF001',
            'username' => 'janedoe',
            'role' => 'staff',
            'fname' => 'Jane',
            'lname' => 'Doe',
            'email' => 'jane@example.com',
            'phone' => '+254700000000',
            'department_id' => $unit->id,
            'position' => 'Officer',
            'employment_type' => 'Permanent',
            'hire_date' => '2025-01-15',
            'status' => 'Active',
        ]);

        $response->assertRedirect(route('admin.staffmanagement'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'email' => 'jane@example.com',
            'username' => 'janedoe',
            'staff_no' => 'STAFF001',
            'role' => 'staff',
        ]);

        $user = User::where('email', 'jane@example.com')->firstOrFail();

        $this->assertTrue($user->hasRole('staff'));

        $this->assertDatabaseHas('staff', [
            'user_id' => $user->id,
            'staff_no' => 'STAFF001',
            'fname' => 'Jane',
            'lname' => 'Doe',
            'department_id' => $unit->id,
            'department' => 'HR',
            'position' => 'Officer',
            'employment_type' => 'Permanent',
            'status' => 'Active',
        ]);

        Mail::assertSent(StaffCredentialsMail::class, fn ($mail) => $mail->hasTo('jane@example.com'));
    }

    public function test_can_upload_staff_photo_on_create(): void
    {
        Mail::fake();
        Storage::fake('public');

        $this->post('/staffmanagement', [
            'staff_no' => 'STAFF002',
            'username' => 'kmensah',
            'role' => 'staff',
            'fname' => 'Kwame',
            'lname' => 'Mensah',
            'email' => 'kwame@example.com',
            'status' => 'Active',
            'photo' => UploadedFile::fake()->image('avatar.jpg'),
        ]);

        $staff = Staff::where('staff_no', 'STAFF002')->firstOrFail();

        $this->assertNotNull($staff->photo_path);
        Storage::disk('public')->assertExists($staff->photo_path);
    }

    public function test_validation_requires_required_fields(): void
    {
        $response = $this->post('/staffmanagement', []);

        $response->assertSessionHasErrors(['staff_no', 'username', 'role', 'fname', 'lname', 'email', 'status']);
    }

    public function test_role_must_exist(): void
    {
        $response = $this->post('/staffmanagement', [
            'staff_no' => 'STAFF003',
            'username' => 'baduser',
            'role' => 'not-a-real-role',
            'fname' => 'Bad',
            'lname' => 'Role',
            'email' => 'bad@example.com',
            'status' => 'Active',
        ]);

        $response->assertSessionHasErrors('role');
    }

    public function test_staff_no_must_be_unique(): void
    {
        Staff::factory()->create(['staff_no' => 'DUP001']);

        $response = $this->post('/staffmanagement', [
            'staff_no' => 'DUP001',
            'username' => 'amaowusu',
            'role' => 'staff',
            'fname' => 'Ama',
            'lname' => 'Owusu',
            'email' => 'ama@example.com',
            'status' => 'Active',
        ]);

        $response->assertSessionHasErrors('staff_no');
    }

    public function test_can_update_staff_record_and_syncs_linked_user(): void
    {
        $user = User::factory()->create(['name' => 'Old Name', 'email' => 'old@example.com']);
        $staff = Staff::factory()->create([
            'user_id' => $user->id,
            'fname' => 'Old',
            'lname' => 'Name',
            'department' => 'HR',
            'status' => 'Active',
        ]);

        $finance = \App\Models\Department::factory()->department()->create(['name' => 'Finance']);

        $response = $this->put("/staffmanagement/{$staff->id}", [
            'fname' => 'New',
            'lname' => 'Name',
            'email' => 'new@example.com',
            'department_id' => $finance->id,
            'status' => 'Retired',
        ]);

        $response->assertRedirect(route('admin.staffmanagement'));

        $this->assertDatabaseHas('staff', [
            'id' => $staff->id,
            'department_id' => $finance->id,
            'department' => 'Finance',
            'status' => 'Retired',
        ]);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'New Name',
            'email' => 'new@example.com',
        ]);
    }

    public function test_creating_staff_with_job_position_records_assignment(): void
    {
        Mail::fake();
        $position = JobPosition::factory()->seniorMember()->create();

        $this->post('/staffmanagement', [
            'staff_no' => 'STAFF010',
            'username' => 'posuser',
            'role' => 'staff',
            'fname' => 'Pos',
            'lname' => 'User',
            'email' => 'pos@example.com',
            'status' => 'Active',
            'job_position_id' => $position->id,
        ]);

        $staff = Staff::where('staff_no', 'STAFF010')->firstOrFail();

        $this->assertSame($position->id, $staff->currentPosition->job_position_id);
        $this->assertSame('SM', $staff->staffGroup());
    }

    public function test_changing_job_position_on_edit_logs_promotion_history(): void
    {
        $junior = JobPosition::factory()->juniorStaff()->create();
        $senior = JobPosition::factory()->seniorStaff()->create();
        $staff = Staff::factory()->create();
        $staff->assignPosition($junior);

        $this->put("/staffmanagement/{$staff->id}", [
            'fname' => $staff->fname,
            'lname' => $staff->lname,
            'status' => 'Active',
            'job_position_id' => $senior->id,
        ]);

        $this->assertCount(2, $staff->fresh()->positions);
        $this->assertSame($senior->id, $staff->fresh()->currentPosition->job_position_id);
    }

    public function test_can_delete_staff_record(): void
    {
        $staff = Staff::factory()->create();

        $response = $this->delete("/staffmanagement/{$staff->id}");

        $response->assertRedirect(route('admin.staffmanagement'));
        $this->assertDatabaseMissing('staff', ['id' => $staff->id]);
    }

    public function test_index_search_filters_by_staff_no(): void
    {
        Staff::factory()->create(['staff_no' => 'FIND-ME-123', 'fname' => 'Findable']);
        Staff::factory()->create(['staff_no' => 'OTHER-999', 'fname' => 'Hidden']);

        $response = $this->get('/staffmanagement?search=FIND-ME');

        $response->assertOk();
        $response->assertSee('FIND-ME-123');
        $response->assertDontSee('OTHER-999');
    }
}
