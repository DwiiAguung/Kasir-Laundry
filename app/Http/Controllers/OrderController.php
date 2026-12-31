<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    /**
     * Daftar order / antrean, bisa dicari dan difilter per status.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $orders = Order::with('service')
            // Cari berdasarkan kode invoice, nama, atau no. HP pelanggan
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('invoice_code', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%")
                        ->orWhere('customer_phone', 'like', "%{$search}%");
                });
            })
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest('order_date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $statuses = Order::STATUSES;

        return view('orders.index', compact('orders', 'statuses', 'search', 'status'));
    }

    /**
     * Form tambah order baru.
     */
    public function create()
    {
        $services = Service::orderBy('name')->get();

        return view('orders.create', compact('services'));
    }

    /**
     * Simpan order baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'customer_name' => 'required|string|max:100',
            'customer_phone' => 'required|string|max:20',
            'weight_kg' => 'required|numeric|min:0.1|max:999',
            'order_date' => 'required|date',
            'notes' => 'nullable|string|max:500',
        ]);

        $service = Service::findOrFail($validated['service_id']);

        // PERHITUNGAN TOTAL HARGA:
        // total = berat (kg) x harga per kg layanan.
        // Dihitung di server (bukan dari input form) agar harga tidak bisa dimanipulasi.
        // Hasil dibulatkan ke Rupiah terdekat.
        $validated['total_price'] = (int) round($validated['weight_kg'] * $service->price_per_kg);

        // Data otomatis lainnya
        $validated['invoice_code'] = Order::generateInvoiceCode($validated['order_date']);
        $validated['user_id'] = $request->user()->id; // kasir yang sedang login
        $validated['status'] = 'Diterima';            // order baru selalu berstatus "Diterima"

        $order = Order::create($validated);

        return redirect()->route('orders.show', $order)->with('success', 'Order berhasil dibuat.');
    }

    /**
     * Halaman detail order sekaligus nota/struk yang bisa dicetak.
     */
    public function show(Order $order)
    {
        $order->load('service', 'user');

        return view('orders.show', compact('order'));
    }

    /**
     * Form edit order.
     */
    public function edit(Order $order)
    {
        $services = Service::orderBy('name')->get();

        return view('orders.edit', compact('order', 'services'));
    }

    /**
     * Simpan perubahan order.
     */
    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'customer_name' => 'required|string|max:100',
            'customer_phone' => 'required|string|max:20',
            'weight_kg' => 'required|numeric|min:0.1|max:999',
            'order_date' => 'required|date',
            'notes' => 'nullable|string|max:500',
        ]);

        $service = Service::findOrFail($validated['service_id']);

        // Hitung ulang total harga jika berat atau layanan berubah
        $validated['total_price'] = (int) round($validated['weight_kg'] * $service->price_per_kg);

        $order->update($validated);

        return redirect()->route('orders.show', $order)->with('success', 'Order berhasil diperbarui.');
    }

    /**
     * Ubah status antrean (dipanggil dari dropdown atau tombol cepat di daftar order).
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => ['required', Rule::in(Order::STATUSES)],
        ]);

        $newStatus = $request->input('status');

        // PERUBAHAN STATUS:
        // Jika cucian diambil pelanggan, catat tanggal pengambilan hari ini.
        // Jika status dikembalikan dari "Diambil" ke status sebelumnya, kosongkan lagi tanggal ambil.
        if ($newStatus === 'Diambil') {
            $order->pickup_date = $order->pickup_date ?? now()->toDateString();
        } else {
            $order->pickup_date = null;
        }

        $order->status = $newStatus;
        $order->save();

        return back()->with('success', "Status {$order->invoice_code} diubah menjadi \"{$newStatus}\".");
    }

    /**
     * Hapus order.
     */
    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()->route('orders.index')->with('success', 'Order berhasil dihapus.');
    }
}
