<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::where('email', 'hr@hrms.com')->firstOrFail();

        Employee::updateOrCreate([
            'user_id' => $user->id,
        ], [
            'employee_code' => 'EMP0001',
            'phone' => '1234567890',
            'address' => '123 Main St, City, Country',
            'position' => 'admin',
            'joining_date' => now(),
            'employment_status' => 'active',
        ]);
    }
}
