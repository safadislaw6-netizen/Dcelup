<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class CustomerAddress extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'label',
        'recipient_name',
        'recipient_phone',
        'address',
        'latitude',
        'longitude',
        'is_active',
        'last_used_at',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'is_active' => 'boolean',
            'last_used_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Ringkasan singkat alamat untuk ditampilkan di header lokasi pelanggan.
     */
    public function shortSummary(int $limit = 42): string
    {
        if (!empty(trim((string) $this->label))) {
            $combined = trim($this->label) . ', ' . trim($this->address);

            return Str::limit($combined, $limit);
        }

        return Str::limit(trim($this->address), $limit);
    }

    /**
     * Judul lokasi yang ringkas untuk kartu daftar alamat.
     */
    public function displayTitle(): string
    {
        if (!empty(trim((string) $this->label))) {
            return trim($this->label);
        }

        return Str::limit(trim($this->address), 40);
    }
}
