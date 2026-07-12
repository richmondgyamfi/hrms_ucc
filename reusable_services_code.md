# Reusable Services Workflow and Example Code

This document outlines a practical workflow for introducing reusable services into the HR portal and includes example Laravel-style code that can be adapted to the project.

## 1. Recommended implementation workflow

1. Identify repeated business logic
   - Staff onboarding
   - Approval handling
   - Notifications
   - Access control
   - Reporting and audit logging

2. Extract logic into service classes
   - Place each service in an app/Services namespace
   - Keep services focused on one responsibility
   - Inject dependencies instead of hard-coding behavior

3. Use services in controllers
   - Controllers should coordinate requests, validation, and responses
   - Business logic should live in services

4. Add tests around each service
   - Validate success and failure cases
   - Ensure services are predictable and reusable

5. Refactor existing modules gradually
   - Start with the most repeated flow: staff onboarding
   - Then move approval and notification logic

---

## 2. Suggested structure

```php
app/
  Services/
    StaffOnboardingService.php
    ApprovalWorkflowService.php
    NotificationService.php
    PermissionService.php
    AuditLogService.php
```

---

## 3. Example: Staff onboarding service

```php
<?php

namespace App\Services;

use App\Models\Staff;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\StaffCredentialsMail;

class StaffOnboardingService
{
    public function onboard(array $data): array
    {
        $password = Str::random(12);

        $user = User::create([
            'name' => trim(($data['fname'] ?? '') . ' ' . ($data['lname'] ?? '')),
            'email' => $data['email'],
            'username' => $data['username'],
            'staff_no' => $data['staff_no'],
            'role' => $data['role'],
            'password' => bcrypt($password),
        ]);

        $staff = Staff::create([
            'user_id' => $user->id,
            'department' => $data['department'] ?? null,
            'position' => $data['position'] ?? null,
            'phone' => $data['phone'] ?? null,
            'employment_type' => $data['employment_type'] ?? null,
            'hire_date' => $data['hire_date'] ?? null,
        ]);

        Mail::to($user->email)->send(new StaffCredentialsMail($user, $password));

        return [
            'user' => $user,
            'staff' => $staff,
            'temporary_password' => $password,
        ];
    }
}
```

---

## 4. Example: Approval workflow service

```php
<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class ApprovalWorkflowService
{
    public function approve(object $record, int $approverId): void
    {
        DB::transaction(function () use ($record, $approverId): void {
            $record->status = 'approved';
            $record->approved_by = $approverId;
            $record->approved_at = now();
            $record->save();
        });
    }

    public function reject(object $record, int $approverId, string $reason): void
    {
        DB::transaction(function () use ($record, $approverId, $reason): void {
            $record->status = 'rejected';
            $record->approved_by = $approverId;
            $record->rejection_reason = $reason;
            $record->save();
        });
    }
}
```

---

## 5. Example: Notification service

```php
<?php

namespace App\Services;

use Illuminate\Support\Facades\Notification;

class NotificationService
{
    public function sendApprovalUpdate(object $user, string $message): void
    {
        // Example placeholder for future implementation
        // Notification::send($user, new ApprovalUpdated($message));
    }

    public function sendCredentials(object $user, string $password): void
    {
        // Future implementation can route to email, SMS, or in-app notifications
    }
}
```

---

## 6. Example: Permission service

```php
<?php

namespace App\Services;

class PermissionService
{
    public function canAccess(array $allowedRoles, object $user): bool
    {
        return in_array($user->role, $allowedRoles, true);
    }
}
```

---

## 7. Example: Audit log service

```php
<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class AuditLogService
{
    public function log(string $module, string $action, int $userId, ?array $payload = null): void
    {
        DB::table('audit_logs')->insert([
            'module' => $module,
            'action' => $action,
            'user_id' => $userId,
            'payload' => $payload ? json_encode($payload) : null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
```

---

## 8. Example controller usage

```php
<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\StaffOnboardingService;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function __construct(protected StaffOnboardingService $staffOnboardingService)
    {
    }

    public function store(Request $request)
    {
        $result = $this->staffOnboardingService->onboard($request->all());

        return redirect()->back()->with('success', 'Staff created successfully.');
    }
}
```

---

## 9. Suggested next steps

- Create the service classes under app/Services
- Inject them into controllers instead of keeping logic inline
- Add unit or feature tests for each service
- Introduce a base service pattern if many services will share common behavior

## 10. Recommended first implementation order

1. Staff onboarding service
2. Approval workflow service
3. Notification service
4. Permission service
5. Audit log service

This order follows the most likely repeated workflows in the current project.
