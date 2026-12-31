<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    use HasFactory;

    /**
     * Daftar status antrean secara berurutan.
     */
    public const STATUSES = ['Diterima', 'Proses', 'Selesai', 'Diambil'];

    protected $fillable = [
        'service_id',
        'user_id',
        'invoice_code',
        'customer_name',
        'customer_phone',
        'weight_kg',
        'total_price',
        'status',
        'order_date',
        'pickup_date',
        'notes',
    ];

    protected $casts = [
        'weight_kg' => 'decimal:2',
        'total_price' => 'integer',
        'order_date' => 'date',
        'pickup_date' => 'date',
    ];

    /**
     * Order milik satu layanan.
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Order dicatat oleh satu user (kasir).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Ambil status berikutnya dari urutan STATUSES.
     * Contoh: Diterima -> Proses -> Selesai -> Diambil.
     * Mengembalikan null jika status sudah yang terakhir (Diambil).
     */
    public function nextStatus(): ?string
    {
        $index = array_search($this->status, self::STATUSES);

        return self::STATUSES[$index + 1] ?? null;
    }

    /**
     * Warna badge Bootstrap untuk tiap status.
     */
    public function statusColor(): string
    {
        return match ($this->status) {
            'Diterima' => 'secondary',
            'Proses' => 'warning',
            'Selesai' => 'success',
            'Diambil' => 'primary',
            default => 'light',
        };
    }

    /**
     * Estimasi tanggal selesai = tanggal order + lama pengerjaan layanan.
     */
    public function estimatedDoneDate(): ?Carbon
    {
        if (! $this->order_date || ! $this->service) {
            return null;
        }

        return $this->order_date->copy()->addDays($this->service->duration_days);
    }

    /**
     * Buat kode invoice unik, format: INV-YYYYMMDD-0001.
     * Nomor urut diambil dari invoice terakhir pada tanggal yang sama.
     */
    public static function generateInvoiceCode(?string $date = null): string
    {
        $prefix = 'INV-' . Carbon::parse($date ?? now())->format('Ymd') . '-';

        $lastOrder = self::where('invoice_code', 'like', $prefix . '%')
            ->orderBy('invoice_code', 'desc')
            ->first();

        // Jika sudah ada invoice di tanggal tsb, ambil 4 digit terakhir lalu +1
        $nextNumber = $lastOrder ? ((int) substr($lastOrder->invoice_code, -4)) + 1 : 1;

        return $prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }
}
