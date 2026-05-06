<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GlobalSound extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'description',
        'file_path',
        'preview_path',
        'duration_seconds',
        'file_size_bytes',
        'is_active',
        'is_featured',
        'play_count',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    public function usersWhoFavorite(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_global_sound_favorites')
            ->withTimestamps();
    }

    public function presetDetails(): HasMany
    {
        return $this->hasMany(PresetDetail::class);
    }
}
