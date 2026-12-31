{{-- Form yang dipakai bersama oleh halaman tambah & edit layanan --}}
<div class="mb-3">
    <label for="name" class="form-label">Nama Layanan</label>
    <input id="name" type="text" name="name" value="{{ old('name', $service->name ?? '') }}"
           class="form-control @error('name') is-invalid @enderror" placeholder="Contoh: Cuci Setrika" required>
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="price_per_kg" class="form-label">Harga per Kg</label>
        <div class="input-group">
            <span class="input-group-text">Rp</span>
            <input id="price_per_kg" type="number" name="price_per_kg" min="0" step="500"
                   value="{{ old('price_per_kg', $service->price_per_kg ?? '') }}"
                   class="form-control @error('price_per_kg') is-invalid @enderror" required>
            @error('price_per_kg') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <label for="duration_days" class="form-label">Lama Pengerjaan</label>
        <div class="input-group">
            <input id="duration_days" type="number" name="duration_days" min="1" max="30"
                   value="{{ old('duration_days', $service->duration_days ?? 1) }}"
                   class="form-control @error('duration_days') is-invalid @enderror" required>
            <span class="input-group-text">hari</span>
            @error('duration_days') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan</button>
    <a href="{{ route('services.index') }}" class="btn btn-light">Batal</a>
</div>
