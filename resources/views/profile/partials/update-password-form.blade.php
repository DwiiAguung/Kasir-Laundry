<div class="card h-100">
    <div class="card-header"><i class="bi bi-shield-lock me-2 text-primary"></i> Ubah Password</div>
    <div class="card-body">
        <p class="text-muted small">Gunakan password yang panjang dan acak agar akun tetap aman.</p>

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            @method('PUT')

            {{-- Error untuk form ini disimpan di "bag" bernama updatePassword (bawaan Breeze) --}}
            <div class="mb-3">
                <label for="current_password" class="form-label">Password Saat Ini</label>
                <input id="current_password" type="password" name="current_password" autocomplete="current-password"
                       class="form-control @error('current_password', 'updatePassword') is-invalid @enderror">
                @error('current_password', 'updatePassword') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password Baru</label>
                <input id="password" type="password" name="password" autocomplete="new-password"
                       class="form-control @error('password', 'updatePassword') is-invalid @enderror">
                @error('password', 'updatePassword') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password"
                       class="form-control @error('password_confirmation', 'updatePassword') is-invalid @enderror">
                @error('password_confirmation', 'updatePassword') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex align-items-center gap-3">
                <button type="submit" class="btn btn-primary">Simpan</button>
                @if (session('status') === 'password-updated')
                    <span class="text-success small"><i class="bi bi-check-circle"></i> Password diperbarui.</span>
                @endif
            </div>
        </form>
    </div>
</div>
