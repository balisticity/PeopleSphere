<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Seeder;

class PeopleSphereSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Human Resources', 'Information Technology', 'Finance', 'Marketing', 'Operations', 'Sales'] as $name) {
            Department::firstOrCreate(['name' => $name]);
        }

        $people = [
            ['Admin User',     'admin@peoplesphere.test',    'admin',    'Human Resources',        'EMP-0001', 'System Administrator'],
            ['HR Manager',     'hr@peoplesphere.test',       'hr',       'Human Resources',        'EMP-0002', 'HR Manager'],
            ['Juan Dela Cruz', 'employee@peoplesphere.test', 'employee', 'Information Technology', 'EMP-0003', 'Software Developer'],
        ];

        foreach ($people as [$name, $email, $role, $dept, $no, $position]) {
            $user = User::updateOrCreate(
                ['email' => $email],
                ['name' => $name, 'password' => 'password', 'role' => $role, 'is_active' => true]
            );

            $user->employee()->updateOrCreate([], [
                'department_id' => Department::where('name', $dept)->value('id'),
                'employee_no' => $no,
                'position' => $position,
                'hire_date' => now()->toDateString(),
                'salary' => 30000,
                'status' => 'active',
            ]);
        }
    }
}