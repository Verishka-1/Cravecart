<?php

namespace Database\Seeders;

use App\Models\User;
<<<<<<< HEAD
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

=======
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
>>>>>>> 3b1ef01dc1bf4e926e34d3cd705e511484a5da93
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
<<<<<<< HEAD
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
=======
        // 1. Create the PRE-SET ADMIN
        User::create([
            'name' => 'CraveCart Admin',
            'email' => 'admin@cravecart.com',
            'password' => Hash::make('admin123'), // Use 'admin123' to log in
            'role' => 'admin',
        ]);

        // 2. Create a Sample Seller (For Testing)
        User::create([
            'name' => 'Espiflor Shop',
            'email' => 'seller@cravecart.com',
            'password' => Hash::make('password'),
            'role' => 'seller',
        ]);

        // 3. Create a Sample Buyer (For Testing)
        User::create([
            'name' => 'Juan Dela Cruz',
            'email' => 'buyer@cravecart.com',
            'password' => Hash::make('password'),
            'role' => 'buyer',
        ]);
    }
}
>>>>>>> 3b1ef01dc1bf4e926e34d3cd705e511484a5da93
