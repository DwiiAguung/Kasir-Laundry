<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price_per_kg',
        'duration_days',
    ];

    protected $casts = [
        'price_per_kg' => 'integer',
        'duration_days' => 'integer',
    ];

    /**
     * Satu layanan bisa dipakai oleh banyak order.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
