<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'short_description',
        'description',
        'price',
        'cost_price',
        'stock',
        'image',
        'gallery',
        'available_sizes',
        'available_colors',
        'is_best_seller',
        'is_active',
        'sold_count',
        'rating_avg',
    ];

    protected $casts = [
        'gallery' => 'array',
        'available_sizes' => 'array',
        'available_colors' => 'array',
        'is_best_seller' => 'boolean',
        'is_active' => 'boolean',
        'rating_avg' => 'decimal:2',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews()
    {
        return $this->hasMany(ProductReview::class)->latest();
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public static function resolveImageUrl(?string $path): string
    {
        if (!$path) {
            return asset('images/bouquets/flower-bouquet.jpg');
        }
        if (str_starts_with($path, 'http') || str_starts_with($path, '/')) {
            return $path;
        }
        if (str_starts_with($path, 'images/')) {
            return asset($path);
        }
        return asset('storage/' . $path);
    }

    public function getImageUrlAttribute(): string
    {
        return self::resolveImageUrl($this->image);
    }

    public function getGalleryUrlsAttribute(): array
    {
        $urls = [$this->image_url];
        if (is_array($this->gallery)) {
            foreach ($this->gallery as $img) {
                $url = self::resolveImageUrl($img);
                if (!in_array($url, $urls, true)) {
                    $urls[] = $url;
                }
            }
        }
        return $urls;
    }

    public function getSizeOptionsAttribute(): array
    {
        if (is_array($this->available_sizes) && count($this->available_sizes) > 0) {
            return $this->available_sizes;
        }

        return [
            ['name' => 'Small', 'delta' => 0, 'note' => 'Ringkas & manis (±25 cm)'],
            ['name' => 'Medium', 'delta' => 45000, 'note' => 'Proporsi ideal favorit (±35 cm)'],
            ['name' => 'Large', 'delta' => 95000, 'note' => 'Megah & berkesan (±48 cm)'],
        ];
    }

    public function getColorOptionsAttribute(): array
    {
        if (is_array($this->available_colors) && count($this->available_colors) > 0) {
            return $this->available_colors;
        }

        return [
            ['name' => 'Cream Ivory', 'hex' => '#F3E5D0'],
            ['name' => 'Pure White', 'hex' => '#FFFFFF'],
            ['name' => 'Champagne Gold', 'hex' => '#D8BF9F'],
            ['name' => 'Warm Mocha', 'hex' => '#A78B71'],
            ['name' => 'Soft Sage', 'hex' => '#CBD5C0'],
        ];
    }

    public function getSizeDelta(string $sizeName): int
    {
        foreach ($this->size_options as $option) {
            if (strtolower($option['name'] ?? '') === strtolower($sizeName)) {
                return (int) ($option['delta'] ?? 0);
            }
        }
        return 0;
    }

    public function getHasPriceAttribute(): bool
    {
        return (int) $this->price > 0;
    }

    public function getFormattedPriceAttribute(): string
    {
        if ((int) $this->price <= 0) {
            return '';
        }
        return 'Rp ' . number_format((int) $this->price, 0, ',', '.');
    }
}
