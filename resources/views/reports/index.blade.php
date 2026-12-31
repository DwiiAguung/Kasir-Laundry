@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 page-title">Laporan Pendapatan</h1>
            <p class="text-muted mb-0">
                Periode {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d F Y') }}
                s/d {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d F Y') }}
            </p>
        </div>
        <button type="button" onclick="window.print()" class="btn btn-outline-primary d-print-none">
            <i class="bi bi-printer me-1"></i> Cetak Laporan
        </button>
    </div>

    {{-- Filter rentang tanggal --}}
    <div class="card mb-4 d-print-none">
        <div class="card-body">
            <form method="GET" action="{{ route('reports.index') }}" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label for="start_date" class="form-label small mb-1">Dari Tanggal</label>
                    <input id="start_date" type="date" name="start_date" value="{{ $startDate }}"
                           class="form-control @error('start_date') is-invalid @enderror">
                    @error('start_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label for="end_date" class="form-label small mb-1">Sampai Tanggal</label>
                    <input id="end_date" type="date" name="end_date" value="{{ $endDate }}"
                           class="form-control @error('end_date') is-invalid @enderror">
                    @error('end_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill"><i class="bi bi-funnel me-1"></i> Tampilkan</button>
                    <a href="{{ route('reports.index') }}" class="btn btn-light">Bulan Ini</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Ringkasan --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-teal-soft"><i class="bi bi-receipt"></i></div>
                    <div>
                        <div class="text-muted small">Jumlah Order</div>
                        <div class="stat-value">{{ $totalOrders }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-warning-soft"><i class="bi bi-box-seam"></i></div>
                    <div>
                        <div class="text-muted small">Total Berat</div>
                        <div class="stat-value">{{ number_format($totalWeight, 1, ',', '.') }} kg</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-success-soft"><i class="bi bi-cash-stack"></i></div>
                    <div>
                        <div class="text-muted small">Total Pendapatan</div>
                        <div class="stat-value">Rp {{ number_format($totalIncome, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Riwayat order --}}
    <div class="card">
        <div class="card-header"><i class="bi bi-clock-history me-2 text-primary"></i> Riwayat Order</div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Invoice</th>
                        <th>Pelanggan</th>
                        <th>Layanan</th>
                        <th class="text-end">Berat</th>
                        <th>Status</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="text-nowrap">{{ $order->order_date->format('d/m/Y') }}</td>
                            <td><a href="{{ route('orders.show', $order) }}" class="text-decoration-none">{{ $order->invoice_code }}</a></td>
                            <td>{{ $order->customer_name }}</td>
                            <td>{{ $order->service->name }}</td>
                            <td class="text-end text-nowrap">{{ $order->weight_kg }} kg</td>
                            <td><span class="badge text-bg-{{ $order->statusColor() }}">{{ $order->status }}</span></td>
                            <td class="text-end text-nowrap">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Tidak ada order pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
                @if ($orders->isNotEmpty())
                    <tfoot>
                        <tr class="fw-bold">
                            <td colspan="7" class="text-end">TOTAL PENDAPATAN</td>
                            <td class="text-end text-primary text-nowrap">Rp {{ number_format($totalIncome, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>
@endsection
