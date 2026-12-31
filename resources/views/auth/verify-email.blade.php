@extends('layouts.guest')

@section('title', 'Verifikasi Email')

@section('content')
    <h2 class="h5 fw-bold mb-1">Verifikasi Email</h2>
    <p class="text-muted small mb-4">
        Terima kasih sudah mendaftar! Silakan klik tautan verifikasi yang kami kirim ke email Anda.
        Belum menerima email? Kirim ulang lewat tombol di bawah.
    </p>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success small">Tautan verifikasi baru telah dikirim ke email Anda.</div>
    @endif

    <div class="d-flex justify-content-between align-items-center">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn btn-primary">Kirim Ulang Email</button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-link text-muted">Keluar</button>
        </form>
    </div>
@endsection
