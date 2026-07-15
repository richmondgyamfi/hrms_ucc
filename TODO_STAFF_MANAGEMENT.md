# TODO - Staff Management (Admin CRUD)

## Assumptions (confirmed)

- Staff picture + staff status are stored in `staff` table.
- Existing `staff` table currently has: staff_no, user_id, fname, lname, email, phone, department, position, employment_type, hire_date.

## To implement

1. DB schema update
    - Add columns to `staff` table:
        - `status` enum/string: Active, Inactive, Retired, Resigned, Dead
        - `photo_path` nullable string (path to uploaded image)
2. Model update
    - Update `App\Models\Staff` $fillable + casts.
3. Backend
    - Create `StaffManagementController` with CRUD:
        - index (search + paginate)
        - store (create user + staff record, including photo upload)
        - update
        - destroy (or soft-delete depending on preference)
4. Routes
    - Add routes group under `/admin/staffmanagement`:
        - GET index
        - POST store
        - PUT/PATCH update/{staff}
        - DELETE destroy/{staff}
5. Blade page
    - Create `resources/views/admin/staffmanagement.blade.php`
    - Features:
        - Search input (staff_no, name, department, position)
        - Pagination links
        - Table listing photo, name, role, department/position, status badge
        - Modal or inline form for add/edit including photo upload
        - Action to mark status (inactive/retired/resigned/dead)
