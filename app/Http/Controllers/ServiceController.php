<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Daftar semua layanan.
     */
    public function index()
    {
        $services = Service::withCount('orders')->orderBy('name')->get();

        return view('services.index', compact('services'));
    }

    /**
     * Form tambah layanan.
     */
    public function create()
    {
        return view('services.create');
    }

    /**
     * Simpan layanan baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'price_per_kg' => 'required|integer|min:0',
            'duration_days' => 'required|integer|min:1|max:30',
        ]);

        Service::create($validated);

        return redirect()->route('services.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    /**
     * Form edit layanan.
     */
    public function edit(Service $service)
    {
        return view('services.edit', compact('service'));
    }

    /**
     * Simpan perubahan layanan.
     * Catatan: mengubah harga tidak mengubah total order lama.
     */
    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'price_per_kg' => 'required|integer|min:0',
            'duration_days' => 'required|integer|min:1|max:30',
        ]);

        $service->update($validated);

        return redirect()->route('services.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    /**
     * Hapus layanan.
     */
    public function destroy(Service $service)
    {
        // Layanan yang sudah dipakai di order tidak boleh dihapus agar riwayat tetap utuh
        if ($service->orders()->exists()) {
            return back()->with('error', 'Layanan tidak bisa dihapus karena sudah dipakai pada order.');
        }

        $service->delete();

        return redirect()->route('services.index')->with('success', 'Layanan berhasil dihapus.');
    }
}
