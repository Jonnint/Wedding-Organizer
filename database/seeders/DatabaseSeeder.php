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
        // Create admin user
        User::create([
            'username' => 'admin',
            'email' => 'admin@auralite.com',
            'no_telp' => '081234567890',
            'password' => 'admin123',
            'role' => 'admin',
        ]);

        // Create test user
        User::create([
            'username' => 'user',
            'email' => 'user@auralite.com',
            'no_telp' => '081234567891',
            'password' => 'user123',
            'role' => 'user',
        ]);

        // Seed paket
        $this->call(PaketSeeder::class);
    }
}
