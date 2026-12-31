@extends('layouts.guest')

@section('title', 'Lupa Password')

@section('content')
    <h2 class="h5 fw-bold mb-1">Lupa Password?</h2>
    <p class="text-muted small mb-4">
        Masukkan email Anda, kami akan mengirimkan tautan untuk mengatur ulang password.
    </p>

    @if (session('status'))
        <div class="alert alert-success small">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="mb-4">
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror" required autofocus>
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2">Kirim Tautan Reset</button>

        <p class="text-center small mt-3 mb-0">
            <a href="{{ route('login') }}" class="text-decoration-none"><i class="bi bi-arrow-left"></i> Kembali ke halaman masuk</a>
        </p>
    </form>
@endsection
