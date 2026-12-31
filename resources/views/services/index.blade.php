@extends('layouts.app')

@section('title', 'Layanan')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 page-title">Layanan Laundry</h1>
            <p class="text-muted mb-0">Atur jenis layanan, harga per kg, dan lama pengerjaan.</p>
        </div>
        <a href="{{ route('services.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Layanan
        </a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Nama Layanan</th>
                        <th>Harga / Kg</th>
                        <th>Lama Pengerjaan</th>
                        <th>Dipakai</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($services as $service)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $service->name }}</td>
                            <td>Rp {{ number_format($service->price_per_kg, 0, ',', '.') }}</td>
                            <td>{{ $service->duration_days }} hari</td>
                            <td>{{ $service->orders_count }} order</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('services.edit', $service) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="{{ route('services.destroy', $service) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus layanan {{ $service->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada layanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
