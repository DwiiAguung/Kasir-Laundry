<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Data contoh order selama 30 hari terakhir (termasuk hari ini).
     */
    public function run(): void
    {
        $user = User::first();
        $services = Service::all();

        $customers = [
            ['Budi Santoso', '081234567801'],
            ['Siti Aminah', '081234567802'],
            ['Andi Wijaya', '081234567803'],
            ['Dewi Lestari', '081234567804'],
            ['Rudi Hartono', '081234567805'],
            ['Rina Marlina', '081234567806'],
            ['Agus Salim', '081234567807'],
            ['Fitri Handayani', '081234567808'],
            ['Joko Susilo', '081234567809'],
            ['Maya Sari', '081234567810'],
        ];

        // Buat 40 order acak, diurutkan dari tanggal paling lama
        $daysAgoList = collect(range(1, 40))->map(fn () => rand(0, 30))->sort()->reverse()->values();

        // Pastikan ada beberapa order hari ini
        $daysAgoList = $daysAgoList->merge([0, 0, 0, 0]);

        foreach ($daysAgoList as $daysAgo) {
            $service = $services->random();
            [$name, $phone] = $customers[array_rand($customers)];
            $orderDate = now()->subDays($daysAgo)->toDateString();
            $weight = rand(10, 80) / 10; // 1.0 - 8.0 kg

            // Status menyesuaikan umur order: makin lama, makin mungkin sudah diambil
            if ($daysAgo === 0) {
                $status = collect(['Diterima', 'Proses'])->random();
            } elseif ($daysAgo <= 3) {
                $status = collect(['Proses', 'Selesai'])->random();
            } else {
                $status = collect(['Selesai', 'Diambil', 'Diambil', 'Diambil'])->random();
            }

            Order::create([
                'service_id' => $service->id,
                'user_id' => $user->id,
                'invoice_code' => Order::generateInvoiceCode($orderDate),
                'customer_name' => $name,
                'customer_phone' => $phone,
                'weight_kg' => $weight,
                // Perhitungan total sama seperti di Controller: berat x harga per kg
                'total_price' => (int) round($weight * $service->price_per_kg),
                'status' => $status,
                'order_date' => $orderDate,
                'pickup_date' => $status === 'Diambil'
                    ? now()->subDays($daysAgo)->addDays($service->duration_days)->toDateString()
                    : null,
                'notes' => rand(0, 3) === 0 ? 'Pisahkan pakaian putih' : null,
            ]);
        }
    }
}
