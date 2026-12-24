<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'hr@hrms.com'],
            [
                'name' => 'Dhyey',
                'email' => 'hr@hrms.com',
                'password' => bcrypt('password'),
                'created_at' => now(),
                'email_verified_at' => now(),
                'is_active' => true,
                'remember_token' => Str::random(10),
                'role' => 'admin',
                'updated_at' => now(),
            ],
        );

        $this->call(EmployeeSeeder::class);
    }
}
