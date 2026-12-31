@extends('layouts.app')

@section('title', 'Edit Layanan')

@section('content')
    <h1 class="h3 page-title mb-4">Edit Layanan</h1>

    <div class="card" style="max-width: 640px;">
        <div class="card-body p-4">
            <form action="{{ route('services.update', $service) }}" method="POST">
                @csrf
                @method('PUT')
                @include('services._form')
            </form>
        </div>
    </div>
@endsection
