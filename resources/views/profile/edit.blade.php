@extends('layouts.app')

@section('title', 'Profil')

@section('content')
    <h1 class="h3 page-title mb-4">Profil Akun</h1>

    <div class="row g-4">
        <div class="col-lg-6">
            @include('profile.partials.update-profile-information-form')
        </div>
        <div class="col-lg-6">
            @include('profile.partials.update-password-form')
        </div>
    </div>
@endsection
