<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        $admin = User::updateOrCreate(
            ['email' => 'richmond.nketia@ucc.edu.gh'],
            [
                'name' => 'UCC Admin',
                'password' => Hash::make('Password@123'),
                'username' => 'uccadmin',
                'staff_no' => 'STAFF-ADMIN',
                'role' => 'admin',
            ]
        );
        $admin->assignRole('admin');

        // Staff user
        $staff = User::updateOrCreate(
            ['email' => 'rnketia25@gmail.com'],
            [
                'name' => 'UCC Staff',
                'password' => Hash::make('Password@123'),
                'username' => 'uccstaff',
                'staff_no' => 'STAFF-001',
                'role' => 'staff',
            ]
        );
        $staff->assignRole('staff');
    }
}
