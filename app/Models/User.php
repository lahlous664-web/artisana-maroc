<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'role', 'full_name', 'email', 'password', 'phone', 'city', 'bio',
        'avatar_url', 'banner_url', 'theme_color', 'workshop_name', 'specialty',
        'is_verified', 'newsletter_opt_in', 'favorite_categories', 'profile_views',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_verified' => 'boolean',
            'newsletter_opt_in' => 'boolean',
            'profile_views' => 'integer',
        ];
    }

    public function isVendeur(): bool
    {
        return $this->role === 'vendeur';
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'artisan_id');
    }

    public function contactEvents(): HasMany
    {
        return $this->hasMany(ContactEvent::class, 'artisan_id');
    }

    public function clientContactEvents(): HasMany
    {
        return $this->hasMany(ContactEvent::class, 'client_id');
    }

    public function favoriteCategoryArray(): array
    {
        return array_filter(array_map('trim', explode(',', (string) $this->favorite_categories)));
    }
}