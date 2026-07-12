<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStaffRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'staff_no' => ['required', 'string', 'max:20', Rule::unique('users')->whereNull('deleted_at')],
            'role' => ['required', 'string', 'in:5,6,7'],
            'fname' => ['required', 'string', 'max:255'],
            'lname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'username' => ['required', 'string', 'max:255', Rule::unique('users')->whereNull('deleted_at')],
            'phone' => ['nullable', 'string', 'max:20'],
            'department' => ['nullable', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'employment_type' => ['nullable', 'string', 'in:Permanent,Contract,Part-time'],
            'hire_date' => ['nullable', 'date'],
        ];
    }

    public function attributes(): array
    {
        return [
            'staff_no' => 'staff number',
            'fname' => 'first name',
            'lname' => 'last name',
            'employment_type' => 'employment type',
            'hire_date' => 'hire date',
        ];
    }
}
