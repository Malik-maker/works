<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@works.com',
            'password' => Hash::make('SUPERADMINPASSWORD'),
            'role' => 'superadmin',
        ]);

        User::create([
            'name' => 'Job Uploader',
            'email' => 'jobuploader@works.com',
            'password' => Hash::make('JOBUPLOADERPASSWORD'),
            'role' => 'job_uploader',
        ]);

        User::create([
            'name' => 'Accountant',
            'email' => 'accountant@works.com',
            'password' => Hash::make('ACCOUNTANTPASSWORD'),
            'role' => 'accountant',
        ]);

      


    }
}
