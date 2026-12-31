<div class="card h-100">
    <div class="card-header"><i class="bi bi-person-vcard me-2 text-primary"></i> Informasi Profil</div>
    <div class="card-body">
        <p class="text-muted small">Perbarui nama dan alamat email akun Anda.</p>

        {{-- Form tersembunyi untuk kirim ulang email verifikasi --}}
        <form id="send-verification" method="POST" action="{{ route('verification.send') }}">
            @csrf
        </form>

        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PATCH')

            <div class="mb-3">
                <label for="name" class="form-label">Nama</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}"
                       class="form-control @error('name') is-invalid @enderror" required autocomplete="name">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}"
                       class="form-control @error('email') is-invalid @enderror" required autocomplete="username">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror

                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <div class="small mt-2">
                        Email Anda belum terverifikasi.
                        <button form="send-verification" class="btn btn-link btn-sm p-0 align-baseline">Kirim ulang email verifikasi.</button>
                    </div>
                    @if (session('status') === 'verification-link-sent')
                        <div class="small text-success mt-1">Tautan verifikasi baru telah dikirim.</div>
                    @endif
                @endif
            </div>

            <div class="d-flex align-items-center gap-3">
                <button type="submit" class="btn btn-primary">Simpan</button>
                @if (session('status') === 'profile-updated')
                    <span class="text-success small"><i class="bi bi-check-circle"></i> Tersimpan.</span>
                @endif
            </div>
        </form>
    </div>
</div>
