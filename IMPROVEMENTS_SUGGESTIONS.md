## Suggested Future Improvements (High-Level)

> Note: This document is **not** based on new code changes—only recommendations derived from reviewing the current structure and what is/ isn’t implemented.

### 1) Back-end coverage for routed UI screens
- Many routes are registered as **view-only** (`Route::view(...)`). If these screens are expected to support real workflows (leave approvals, promotions, clearance, contracts, etc.), introduce controllers/services and persist workflow state.
- Replace static “dummy” data in Blade dashboards with data fetched from models.

### 2) Authentication & authorization hardening
- Add consistent **route protection** using Laravel middleware (e.g., `auth`, plus role/permission checks).
- Ensure staff roles (`role` values 5/6/7) are enforced server-side before rendering HR/management actions.

### 3) Credential email safety
- Avoid emailing plaintext temporary passwords where possible; prefer one-time login links or forced password-change flows.
- Ensure the email sending uses appropriate failure handling (logging, retry, and user-facing feedback) and consider queueing.

### 4) Model and migration alignment
- Confirm `users` table columns match what the code writes (`username`, `staff_no`, `role`, and `deleted_at` for soft delete filtering).
- Consider using Laravel SoftDeletes on the `User` model if `deleted_at` is present and referenced.

### 5) Validation completeness
- Extend validation for fields currently optional in the request but created into `Staff` (e.g., ensure `email`/`phone` format constraints, and consistency between request and DB constraints).
- Consider validation rules that depend on `role` (e.g., required department/position for certain roles).

### 6) Add test coverage beyond basic scaffolding
- Existing tests include an `AddStaffTest` but the repository is thinly analyzed here. Expand feature tests for:
  - staff creation (happy path)
  - uniqueness/soft-delete uniqueness behavior
  - mail dispatch behavior
  - validation failures
  - authorization/role gating for admin vs HR vs management screens

### 7) Centralize and standardize view/layout conventions
- Dashboards currently render a lot of hardcoded metrics and simulated charts. Add a data model approach so views can render real figures.
- Standardize common UI components (tables, badges, action buttons) with reusable Blade components.

### 8) Logging, monitoring, and operational readiness
- Add structured logging around staff provisioning and credential delivery.
- Use queued jobs for mail dispatch to keep requests responsive.

### 9) Configuration and environment completeness
- Ensure mail driver, queue driver, and session config are defined and consistent with production requirements.
- Use environment-specific settings (dev vs prod) for password policy and destructive-command safeguards.

### 10) Security review checklist
- Confirm CSRF protection is enabled for all POST forms (Blade `@csrf` is present in the staff creation form).
- Ensure input is never used unsafely in mail templates/views.
- Review session handling and cookie settings for secure defaults.

---
### What this document intentionally does *not* do
- No new features are implemented.
- No code is modified.
- No refactoring plan is proposed beyond the checklist-style recommendations above.

