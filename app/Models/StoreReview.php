<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoreReview extends Model
{
    use HasFactory;

    protected $table = 'customer_reviews';

    protected $fillable = [
        'user_id',
        'reviewer_name',
        'rating',
        'service_tag',
        'comment',
        'photo',
        'helpful_count',
        'is_approved',
    ];

    protected $casts = [
        'rating' => 'integer',
        'helpful_count' => 'integer',
        'is_approved' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getInitialAttribute(): string
    {
        $name = trim((string) $this->reviewer_name);
        return $name !== '' ? mb_strtoupper(mb_substr($name, 0, 1)) : 'P';
    }

    public function getAvatarColorAttribute(): string
    {
        $palette = [
            'bg-amber-600 text-white',
            'bg-emerald-600 text-white',
            'bg-sky-600 text-white',
            'bg-rose-600 text-white',
            'bg-violet-600 text-white',
            'bg-teal-600 text-white',
            'bg-orange-600 text-white',
        ];
        $idx = abs(crc32((string) $this->reviewer_name)) % count($palette);
        return $palette[$idx];
    }

    public function getPhotoUrlAttribute(): ?string
    {
        if (!$this->photo) {
            return null;
        }
        if (str_starts_with($this->photo, 'http://') || str_starts_with($this->photo, 'https://')) {
            return $this->photo;
        }
        return asset($this->photo);
    }
}
