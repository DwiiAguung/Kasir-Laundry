<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaundryTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Service $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->service = Service::create(['name' => 'Cuci Setrika', 'price_per_kg' => 7000, 'duration_days' => 3]);
    }

    private function makeOrder(array $attributes = []): Order
    {
        return Order::create(array_merge([
            'service_id' => $this->service->id,
            'user_id' => $this->user->id,
            'invoice_code' => Order::generateInvoiceCode(),
            'customer_name' => 'Budi',
            'customer_phone' => '0812',
            'weight_kg' => 2,
            'total_price' => 14000,
            'status' => 'Diterima',
            'order_date' => now()->toDateString(),
        ], $attributes));
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/orders')->assertRedirect('/login');
    }

    public function test_all_pages_render(): void
    {
        $order = $this->makeOrder();
        $this->actingAs($this->user);

        foreach (['/dashboard', '/orders', '/orders/create', "/orders/{$order->id}", "/orders/{$order->id}/edit",
                  '/services', '/services/create', "/services/{$this->service->id}/edit", '/reports', '/profile'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_total_price_is_calculated_on_server(): void
    {
        $response = $this->actingAs($this->user)->post('/orders', [
            'service_id' => $this->service->id,
            'customer_name' => 'Siti',
            'customer_phone' => '0813',
            'weight_kg' => 2.5,
            'order_date' => now()->toDateString(),
            'total_price' => 1, // harus diabaikan
        ]);

        $order = Order::first();
        $response->assertRedirect("/orders/{$order->id}");
        $this->assertSame(17500, $order->total_price);
        $this->assertSame('Diterima', $order->status);
        $this->assertSame('INV-' . now()->format('Ymd') . '-0001', $order->invoice_code);
    }

    public function test_invoice_number_increments_per_day(): void
    {
        $this->makeOrder();
        $this->assertSame('INV-' . now()->format('Ymd') . '-0002', Order::generateInvoiceCode());
    }

    public function test_status_change_sets_and_clears_pickup_date(): void
    {
        $order = $this->makeOrder(['status' => 'Selesai']);
        $this->actingAs($this->user);

        $this->patch("/orders/{$order->id}/status", ['status' => 'Diambil'])->assertSessionHasNoErrors();
        $order->refresh();
        $this->assertSame('Diambil', $order->status);
        $this->assertNotNull($order->pickup_date);
        $this->assertNull($order->nextStatus());

        $this->patch("/orders/{$order->id}/status", ['status' => 'Proses']);
        $order->refresh();
        $this->assertSame('Proses', $order->status);
        $this->assertNull($order->pickup_date);
        $this->assertSame('Selesai', $order->nextStatus());

        $this->patch("/orders/{$order->id}/status", ['status' => 'Ngawur'])->assertSessionHasErrors('status');
    }

    public function test_service_in_use_cannot_be_deleted(): void
    {
        $this->makeOrder();

        $this->actingAs($this->user)->delete("/services/{$this->service->id}");

        $this->assertModelExists($this->service);
    }

    public function test_report_sums_income_in_date_range(): void
    {
        $this->makeOrder(['order_date' => now()->subDays(40)->toDateString(), 'total_price' => 99999,
                          'invoice_code' => 'INV-OLD-0001']);
        $this->makeOrder(['total_price' => 14000]);

        $response = $this->actingAs($this->user)->get('/reports?start_date=' . now()->subDays(7)->toDateString()
            . '&end_date=' . now()->toDateString());

        $response->assertOk()->assertViewHas('totalIncome', 14000);
    }
}
