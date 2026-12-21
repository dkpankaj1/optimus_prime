<?php

namespace Database\Seeders;

use App\Models\User;
use App\UserRole;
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
        User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'admin@example.com',
            'password' => 'password',
            'role' => UserRole::SuperAdmin,
        ]);

        User::factory()->create([
            'name' => 'Priya',
            'email' => 'priya@example.com',
            'password' => 'password',
        ]);

        User::factory()->create([
            'name' => 'Rahul',
            'email' => 'rahul@example.com',
            'password' => 'password',
        ]);
    }
}
