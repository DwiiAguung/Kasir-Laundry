@extends('layouts.app')

@section('title', 'Edit Order')

@section('content')
    <h1 class="h3 page-title mb-1">Edit Order</h1>
    <p class="text-muted mb-4">{{ $order->invoice_code }} &middot; Status: {{ $order->status }}</p>

    <div class="card" style="max-width: 860px;">
        <div class="card-body p-4">
            <form action="{{ route('orders.update', $order) }}" method="POST">
                @csrf
                @method('PUT')
                @include('orders._form')
            </form>
        </div>
    </div>
@endsection
