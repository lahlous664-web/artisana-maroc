<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'artisan_id', 'category_id', 'title', 'description',
        'price_mad', 'city', 'image_url', 'status', 'views_count',
    ];

    protected function casts(): array
    {
        return [
            'price_mad' => 'decimal:2',
            'views_count' => 'integer',
        ];
    }

    public function artisan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'artisan_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order')->orderBy('id');
    }

    public function contactEvents(): HasMany
    {
        return $this->hasMany(ContactEvent::class);
    }
}