<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'is_active',
        'daily_sleep_target_minutes',
        'notification_enabled',
        'theme_preference',
        'auto_start_default_sound',
        'default_sound_preset_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'notification_enabled' => 'boolean',
            'auto_start_default_sound' => 'boolean',
        ];
    }

    public function sleepSessions(): HasMany
    {
        return $this->hasMany(SleepSession::class);
    }

    public function sleepScores(): HasMany
    {
        return $this->hasMany(SleepScore::class);
    }

    public function soundPresets(): HasMany
    {
        return $this->hasMany(UserSoundPreset::class);
    }

    public function favoriteSounds(): BelongsToMany
    {
        return $this->belongsToMany(GlobalSound::class, 'user_global_sound_favorites')
            ->withTimestamps();
    }

    public function defaultSoundPreset(): BelongsTo
    {
        return $this->belongsTo(UserSoundPreset::class, 'default_sound_preset_id');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(UserReport::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
