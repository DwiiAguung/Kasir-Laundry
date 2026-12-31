@extends('layouts.app')

@section('title', 'Order Baru')

@section('content')
    <h1 class="h3 page-title mb-4">Order Baru</h1>

    @if ($services->isEmpty())
        <div class="alert alert-warning">
            Belum ada layanan. Silakan <a href="{{ route('services.create') }}">tambah layanan</a> terlebih dahulu.
        </div>
    @endif

    <div class="card" style="max-width: 860px;">
        <div class="card-body p-4">
            <form action="{{ route('orders.store') }}" method="POST">
                @csrf
                @include('orders._form')
            </form>
        </div>
    </div>
@endsection
