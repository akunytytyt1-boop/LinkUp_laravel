<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'display_name',
        'birth_date',
        'gender',           // <-- Biarkan yang ini (Asli)
        'search_preference',
        'bio',
        'age',              // <-- Tambahan baru
        'location',
        'min_age',          // <-- Tambahkan ini
        'max_age',          // <-- Tambahkan ini
        'max_distance',     // <-- Tambahkan ini
        'preferred_gender',         // <-- Tambahan baru
        'location_name',
        'latitude',
        'longitude',
        'is_verified',
        'daily_question',
        'daily_answer',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'is_verified' => 'boolean',
            'latitude' => 'decimal:8',
            'longitude' => 'decimal:8',
        ];
    }

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(ProfilePhoto::class)->orderBy('sort_order');
    }

    public function primaryPhoto()
    {
        return $this->hasOne(ProfilePhoto::class)->where('is_primary', true);
    }
}