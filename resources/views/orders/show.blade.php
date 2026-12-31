@extends('layouts.app')

@section('title', 'Nota ' . $order->invoice_code)

@section('content')
    {{-- Tombol aksi (tidak ikut tercetak) --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 d-print-none">
        <a href="{{ route('orders.index') }}" class="btn btn-light">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
        <div class="d-flex gap-2">
            <a href="{{ route('orders.edit', $order) }}" class="btn btn-outline-primary">
                <i class="bi bi-pencil me-1"></i> Edit
            </a>
            <button type="button" onclick="window.print()" class="btn btn-primary">
                <i class="bi bi-printer me-1"></i> Cetak Nota
            </button>
        </div>
    </div>

    {{-- Nota / Struk --}}
    <div class="receipt">
        <div class="text-center">
            <div class="fs-2 text-primary"><i class="bi bi-basket2-fill"></i></div>
            <h2 class="h5 fw-bold mb-0">{{ config('app.name') }}</h2>
            <div class="small text-muted">Jl. Bersih Wangi No. 1 &middot; 0812-3456-7890</div>
        </div>

        <div class="dashed"></div>

        <table class="w-100">
            <tr>
                <td class="text-muted">No. Nota</td>
                <td class="text-end fw-bold">{{ $order->invoice_code }}</td>
            </tr>
            <tr>
                <td class="text-muted">Tanggal</td>
                <td class="text-end">{{ $order->order_date->translatedFormat('d F Y') }}</td>
            </tr>
            <tr>
                <td class="text-muted">Est. Selesai</td>
                <td class="text-end">{{ $order->estimatedDoneDate()?->translatedFormat('d F Y') }}</td>
            </tr>
            @if ($order->pickup_date)
                <tr>
                    <td class="text-muted">Diambil</td>
                    <td class="text-end">{{ $order->pickup_date->translatedFormat('d F Y') }}</td>
                </tr>
            @endif
            <tr>
                <td class="text-muted">Kasir</td>
                <td class="text-end">{{ $order->user->name }}</td>
            </tr>
        </table>

        <div class="dashed"></div>

        <table class="w-100">
            <tr>
                <td class="text-muted">Pelanggan</td>
                <td class="text-end fw-semibold">{{ $order->customer_name }}</td>
            </tr>
            <tr>
                <td class="text-muted">No. HP</td>
                <td class="text-end">{{ $order->customer_phone }}</td>
            </tr>
        </table>

        <div class="dashed"></div>

        {{-- Rincian perhitungan: berat x harga per kg.
             Harga per kg diambil dari total / berat, supaya tetap sesuai harga saat transaksi
             walaupun tarif layanan diubah di kemudian hari. --}}
        <div class="fw-semibold">{{ $order->service->name }}</div>
        <div class="d-flex justify-content-between">
            <span class="text-muted">{{ $order->weight_kg }} kg x Rp {{ number_format(round($order->total_price / $order->weight_kg), 0, ',', '.') }}</span>
            <span>Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
        </div>

        <div class="dashed"></div>

        <div class="d-flex justify-content-between align-items-center">
            <span class="fw-bold">TOTAL</span>
            <span class="fs-4 fw-bold text-primary">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-2">
            <span class="text-muted">Status</span>
            <span class="badge text-bg-{{ $order->statusColor() }}">{{ $order->status }}</span>
        </div>

        @if ($order->notes)
            <div class="dashed"></div>
            <div class="small"><span class="text-muted">Catatan:</span> {{ $order->notes }}</div>
        @endif

        <div class="dashed"></div>

        <div class="text-center small text-muted">
            Terima kasih telah menggunakan layanan kami 🙏<br>
            Simpan nota ini sebagai bukti pengambilan cucian.
        </div>
    </div>

@endsection
