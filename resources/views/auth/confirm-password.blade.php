@extends('layouts.guest')

@section('title', 'Konfirmasi Password')

@section('content')
    <h2 class="h5 fw-bold mb-1">Konfirmasi Password</h2>
    <p class="text-muted small mb-4">Ini area aman. Masukkan password Anda untuk melanjutkan.</p>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div class="mb-4">
            <label for="password" class="form-label">Password</label>
            <input id="password" type="password" name="password"
                   class="form-control @error('password') is-invalid @enderror" required autocomplete="current-password">
            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2">Konfirmasi</button>
    </form>
@endsection
