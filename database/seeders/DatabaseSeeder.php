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
        // Customer: Robert Johnson
        User::updateOrCreate(
            ['email' => 'robert.johnson@email.com'],
            [
                'name' => 'Robert Johnson',
                'password' => bcrypt('ABC-1234'),
            ]
        );

        // Admin
        User::updateOrCreate(
            ['email' => 'admin@autocheck.com'],
            [
                'name' => 'Admin',
                'username' => 'admin',
                'password' => bcrypt('password'),
            ]
        );

        // Staff
        User::updateOrCreate(
            ['email' => 'staff1@autocheck.com'],
            [
                'name' => 'Staff 1',
                'username' => 'staff1',
                'password' => bcrypt('password'),
            ]
        );
    }
}
