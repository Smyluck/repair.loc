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
            'name' => 'Dispatcher One',
            'email' => 'dispatcher@example.com',
            'password' => bcrypt('password'),
            'role' => UserRole::Dispatcher->value,
        ]);

        User::factory()->create([
            'name' => 'Master One',
            'email' => 'master@example.com',
            'password' => bcrypt('password'),
            'role' => UserRole::Master->value,
        ]);

        User::factory()->create([
            'name' => 'Master Two',
            'email' => 'master2@example.com',
            'password' => bcrypt('password'),
            'role' => UserRole::Master->value,
        ]);
    }
}
