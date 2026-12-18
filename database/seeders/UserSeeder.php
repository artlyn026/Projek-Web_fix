<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminPassword = config('app.seed_admin_password');
        $employeePassword = config('app.seed_employee_password');

        if (! is_string($adminPassword) || $adminPassword === '' ||
            ! is_string($employeePassword) || $employeePassword === '') {
            throw new RuntimeException(
                'SEED_ADMIN_PASSWORD and SEED_EMPLOYEE_PASSWORD must be set before seeding users.'
            );
        }

        User::create([
            'username' => 'admin',
            'password' => Hash::make($adminPassword),
            'nama_lengkap' => 'Administrator Utama',
            'role' => 'admin',
            'status' => 'aktif'
        ]);

        User::create([
            'username' => 'budi',
            'password' => Hash::make($employeePassword),
            'nama_lengkap' => 'Budi Santoso',
            'role' => 'karyawan',
            'status' => 'aktif'
        ]);
    }
}