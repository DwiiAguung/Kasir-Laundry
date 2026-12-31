{{-- Form yang dipakai bersama oleh halaman tambah & edit order --}}
<div class="row">
    <div class="col-md-6 mb-3">
        <label for="customer_name" class="form-label">Nama Pelanggan</label>
        <input id="customer_name" type="text" name="customer_name"
               value="{{ old('customer_name', $order->customer_name ?? '') }}"
               class="form-control @error('customer_name') is-invalid @enderror" required>
        @error('customer_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="customer_phone" class="form-label">No. HP / WhatsApp</label>
        <input id="customer_phone" type="text" name="customer_phone"
               value="{{ old('customer_phone', $order->customer_phone ?? '') }}"
               class="form-control @error('customer_phone') is-invalid @enderror" placeholder="08xxxxxxxxxx" required>
        @error('customer_phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="service_id" class="form-label">Layanan</label>
        <select id="service_id" name="service_id" class="form-select @error('service_id') is-invalid @enderror" required>
            <option value="">-- Pilih Layanan --</option>
            @foreach ($services as $service)
                {{-- data-price hanya untuk preview harga di browser --}}
                <option value="{{ $service->id }}" data-price="{{ $service->price_per_kg }}"
                        @selected(old('service_id', $order->service_id ?? '') == $service->id)>
                    {{ $service->name }} - Rp {{ number_format($service->price_per_kg, 0, ',', '.') }}/kg ({{ $service->duration_days }} hari)
                </option>
            @endforeach
        </select>
        @error('service_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-3 mb-3">
        <label for="weight_kg" class="form-label">Berat</label>
        <div class="input-group">
            <input id="weight_kg" type="number" name="weight_kg" step="0.1" min="0.1"
                   value="{{ old('weight_kg', $order->weight_kg ?? '') }}"
                   class="form-control @error('weight_kg') is-invalid @enderror" required>
            <span class="input-group-text">kg</span>
            @error('weight_kg') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <label for="order_date" class="form-label">Tanggal Order</label>
        <input id="order_date" type="date" name="order_date"
               value="{{ old('order_date', isset($order) ? $order->order_date->format('Y-m-d') : now()->format('Y-m-d')) }}"
               class="form-control @error('order_date') is-invalid @enderror" required>
        @error('order_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label for="notes" class="form-label">Catatan <span class="text-muted fw-normal">(opsional)</span></label>
    <textarea id="notes" name="notes" rows="2" class="form-control @error('notes') is-invalid @enderror"
              placeholder="Contoh: pisahkan pakaian putih, jangan pakai pewangi">{{ old('notes', $order->notes ?? '') }}</textarea>
    @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

{{-- Preview total harga (perhitungan final tetap dilakukan di server) --}}
<div class="alert bg-teal-soft border-0 d-flex justify-content-between align-items-center">
    <span><i class="bi bi-calculator me-1"></i> Estimasi Total</span>
    <span class="fs-4 fw-bold" id="total-preview">Rp 0</span>
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan Order</button>
    <a href="{{ route('orders.index') }}" class="btn btn-light">Batal</a>
</div>

@push('scripts')
<script>
    // Hitung preview total = berat x harga per kg (hanya tampilan, server tetap menghitung ulang)
    const serviceSelect = document.getElementById('service_id');
    const weightInput = document.getElementById('weight_kg');
    const totalPreview = document.getElementById('total-preview');

    function updateTotal() {
        const selected = serviceSelect.options[serviceSelect.selectedIndex];
        const price = parseFloat(selected?.dataset.price || 0);
        const weight = parseFloat(weightInput.value || 0);
        const total = Math.round(price * weight);

        totalPreview.textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

    serviceSelect.addEventListener('change', updateTotal);
    weightInput.addEventListener('input', updateTotal);
    updateTotal();
</script>
@endpush
