<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'hr@hrms.com',
            'password' => bcrypt('password'),
            'created_at' => now(),
            'email_verified_at' => now(),
            'id' => 1,
            'is_active' => true,
            'remember_token' => \Illuminate\Support\Str::random(10),
            'role' => 'admin',
            'updated_at' => now(),

        ]);
    }
}
