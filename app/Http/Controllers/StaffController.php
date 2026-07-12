<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStaffRequest;
use App\Mail\StaffCredentialsMail;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class StaffController extends Controller
{
    public function create(): View
    {
        return view('admin.addstaff');
    }

    public function store(StoreStaffRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $password = Str::random(12);

        $user = User::create([
            'name' => $validated['fname'].' '.$validated['lname'],
            'email' => $validated['email'],
            'password' => $password,
            'username' => $validated['username'],
            'staff_no' => $validated['staff_no'],
            'role' => $validated['role'],
        ]);

        $staff = Staff::create([
            'staff_no' => $validated['staff_no'],
            'user_id' => $user->id,
            'fname' => $validated['fname'],
            'lname' => $validated['lname'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'department' => $validated['department'] ?? null,
            'position' => $validated['position'] ?? null,
            'employment_type' => $validated['employment_type'] ?? null,
            'hire_date' => $validated['hire_date'] ?? null,
        ]);

        Mail::to($user->email)->send(new StaffCredentialsMail([
            'username' => $user->username,
            'email' => $user->email,
            'password' => $password,
            'url' => route('home'),
        ]));

        return redirect()->route('admin.addstaff')->with('success', 'Staff account created successfully. Login credentials have been emailed.');
    }
}
