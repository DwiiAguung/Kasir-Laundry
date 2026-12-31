@extends('layouts.app')

@section('title', 'Tambah Layanan')

@section('content')
    <h1 class="h3 page-title mb-4">Tambah Layanan</h1>

    <div class="card" style="max-width: 640px;">
        <div class="card-body p-4">
            <form action="{{ route('services.store') }}" method="POST">
                @csrf
                @include('services._form')
            </form>
        </div>
    </div>
@endsection
