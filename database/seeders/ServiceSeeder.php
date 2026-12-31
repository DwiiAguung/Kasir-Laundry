<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Data contoh layanan laundry.
     */
    public function run(): void
    {
        $services = [
            ['name' => 'Cuci Kering', 'price_per_kg' => 5000, 'duration_days' => 2],
            ['name' => 'Cuci Setrika', 'price_per_kg' => 7000, 'duration_days' => 3],
            ['name' => 'Setrika Saja', 'price_per_kg' => 4000, 'duration_days' => 2],
            ['name' => 'Express (1 Hari)', 'price_per_kg' => 12000, 'duration_days' => 1],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
