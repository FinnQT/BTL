<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Employee;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Tạo nhân viên cho admin (không phòng ban)
        $employee = Employee::create([
            'department_id' => null,       // 👈 để trống
            'employee_code' => 'ADMIN001',
            'full_name'     => 'Quản trị viên',
            'dob'           => '1990-01-01',
            'hometown'      => 'Hà Nội',
        ]);

        // 2. Tạo tài khoản admin gắn với employee
        User::create([
            'name'        => 'admin',
            'email'       => 'admin@gmail.com',
            'password'    => Hash::make('123456'),
            'role'        => 'admin',
            'employee_id' => $employee->id,
        ]);
    }
}
