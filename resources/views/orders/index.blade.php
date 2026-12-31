@extends('layouts.app')

@section('title', 'Daftar Order')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 page-title">Order & Antrean</h1>
            <p class="text-muted mb-0">Kelola transaksi dan ubah status cucian pelanggan.</p>
        </div>
        <a href="{{ route('orders.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Order Baru
        </a>
    </div>

    {{-- Filter pencarian & status --}}
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('orders.index') }}" class="row g-2 align-items-end">
                <div class="col-md-6">
                    <label class="form-label small mb-1">Cari</label>
                    <input type="text" name="search" value="{{ $search }}" class="form-control"
                           placeholder="Kode invoice, nama, atau no. HP">
                </div>
                <div class="col-md-3">
                    <label class="form-label small mb-1">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        @foreach ($statuses as $item)
                            <option value="{{ $item }}" @selected($status === $item)>{{ $item }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill"><i class="bi bi-search me-1"></i> Filter</button>
                    <a href="{{ route('orders.index') }}" class="btn btn-light">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Layanan</th>
                        <th class="text-end">Berat</th>
                        <th class="text-end">Total</th>
                        <th style="min-width: 260px;">Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td>
                                <a href="{{ route('orders.show', $order) }}" class="fw-semibold text-decoration-none">
                                    {{ $order->invoice_code }}
                                </a>
                            </td>
                            <td class="text-nowrap">{{ $order->order_date->format('d/m/Y') }}</td>
                            <td>
                                <div class="fw-semibold">{{ $order->customer_name }}</div>
                                <div class="small text-muted">{{ $order->customer_phone }}</div>
                            </td>
                            <td>{{ $order->service->name }}</td>
                            <td class="text-end text-nowrap">{{ $order->weight_kg }} kg</td>
                            <td class="text-end text-nowrap fw-semibold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    {{-- Ubah status lewat dropdown: form otomatis terkirim saat pilihan diganti --}}
                                    <form action="{{ route('orders.status', $order) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="form-select form-select-sm border-{{ $order->statusColor() }}"
                                                onchange="this.form.submit()">
                                            @foreach ($statuses as $item)
                                                <option value="{{ $item }}" @selected($order->status === $item)>{{ $item }}</option>
                                            @endforeach
                                        </select>
                                    </form>

                                    {{-- Tombol cepat: naikkan ke status berikutnya --}}
                                    @if ($order->nextStatus())
                                        <form action="{{ route('orders.status', $order) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="{{ $order->nextStatus() }}">
                                            <button type="submit" class="btn btn-sm btn-primary text-nowrap"
                                                    title="Ubah ke {{ $order->nextStatus() }}">
                                                {{ $order->nextStatus() }} <i class="bi bi-arrow-right"></i>
                                            </button>
                                        </form>
                                    @else
                                        <span class="badge text-bg-primary"><i class="bi bi-check2-all"></i> Tuntas</span>
                                    @endif
                                </div>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-light" title="Nota">
                                    <i class="bi bi-printer"></i>
                                </a>
                                <a href="{{ route('orders.edit', $order) }}" class="btn btn-sm btn-light" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('orders.destroy', $order) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus order {{ $order->invoice_code }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light text-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Belum ada order.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($orders->hasPages())
            <div class="card-footer bg-white border-0 pt-3">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
@endsection
