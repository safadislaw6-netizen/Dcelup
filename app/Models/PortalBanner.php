<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class PortalBanner extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'title',
        'subtitle',
        'badge_text',
        'button_text',
        'button_url',
        'image',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'product_id' => 'integer',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function resolvedImageUrl(): string
    {
        if (! empty($this->image)) {
            if (Str::startsWith($this->image, ['http://', 'https://', 'images/', '/'])) {
                return Str::startsWith($this->image, ['http://', 'https://', '/'])
                    ? $this->image
                    : asset($this->image);
            }

            return asset('storage/' . $this->image);
        }

        if ($this->product && ! empty($this->product->image)) {
            return asset('storage/' . $this->product->image);
        }

        return asset('images/banner-chicken-1.jpg');
    }

    public function resolvedButtonUrl(): string
    {
        if (! empty(trim((string) $this->button_url))) {
            return trim((string) $this->button_url);
        }

        if ($this->product) {
            return route('products.show', $this->product);
        }

        return route('products.index');
    }
}
