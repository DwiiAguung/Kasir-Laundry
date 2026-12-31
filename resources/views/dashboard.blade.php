@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 page-title">Dashboard</h1>
            <p class="text-muted mb-0">{{ now()->translatedFormat('l, d F Y') }}</p>
        </div>
        <a href="{{ route('orders.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Order Baru
        </a>
    </div>

    {{-- 3 Card ringkasan --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-teal-soft"><i class="bi bi-receipt"></i></div>
                    <div>
                        <div class="text-muted small">Order Hari Ini</div>
                        <div class="stat-value">{{ $todayOrders }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-warning-soft"><i class="bi bi-arrow-repeat"></i></div>
                    <div>
                        <div class="text-muted small">Cucian Masih Proses</div>
                        <div class="stat-value">{{ $inProcess }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-success-soft"><i class="bi bi-cash-stack"></i></div>
                    <div>
                        <div class="text-muted small">Total Pendapatan Hari Ini</div>
                        <div class="stat-value">Rp {{ number_format($todayIncome, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Antrean aktif --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="bi bi-list-ol me-2 text-primary"></i> Antrean Aktif (belum diambil)</span>
            <a href="{{ route('orders.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Pelanggan</th>
                        <th>Layanan</th>
                        <th>Estimasi Selesai</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($activeOrders as $order)
                        <tr>
                            <td><a href="{{ route('orders.show', $order) }}" class="fw-semibold text-decoration-none">{{ $order->invoice_code }}</a></td>
                            <td>{{ $order->customer_name }}</td>
                            <td>{{ $order->service->name }}</td>
                            <td>{{ $order->estimatedDoneDate()?->format('d/m/Y') }}</td>
                            <td><span class="badge text-bg-{{ $order->statusColor() }}">{{ $order->status }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Tidak ada antrean aktif. 🎉</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
