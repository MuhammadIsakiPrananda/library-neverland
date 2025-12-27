<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        // Create default admin user
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@perpustakaan.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create staff user
        User::create([
            'name' => 'Staff Perpustakaan',
            'email' => 'staff@perpustakaan.com',
            'password' => Hash::make('password'),
            'role' => 'staff',
        ]);

        $this->command->info('Users created successfully!');
        $this->command->info('Admin: admin@perpustakaan.com / password');
        $this->command->info('Staff: staff@perpustakaan.com / password');
    }
}
