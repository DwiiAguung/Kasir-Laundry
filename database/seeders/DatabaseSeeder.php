<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Jalankan: php artisan migrate:fresh --seed
     */
    public function run(): void
    {
        // Akun Admin/Kasir untuk login
        User::create([
            'name' => 'Admin Kasir',
            'email' => 'admin@laundry.test',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        $this->call([
            ServiceSeeder::class,
            OrderSeeder::class,
        ]);
    }
}
