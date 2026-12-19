<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BankSampah extends Model
{
    protected $fillable = [
        'name',
        'address',
        'latitude',
        'longitude',
        'whatsapp',
        'status',
        'waste_type',
        'qris_image',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    /**
     * Relasi ke jam operasional bank sampah.
     */
    public function operatingHours(): HasMany
    {
        return $this->hasMany(
            BankSampahOperatingHour::class,
            'bank_sampah_id'
        );
    }

    public function marketplaceProducts(): HasMany
    {
        return $this->hasMany(MarketplaceProduct::class, 'bank_sampah_id');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'bank_sampah_id');
    }
}