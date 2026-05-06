<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class SleepSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'started_at',
        'ended_at',
        'duration_minutes',
        'target_minutes',
        'target_delta_minutes',
        'disturbance_count',
        'mood_before',
        'mood_after',
        'subjective_rating',
        'notes',
        'source',
        'status',
        'sleep_debt_minutes',
        'sound_preset_id',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function soundPreset(): BelongsTo
    {
        return $this->belongsTo(UserSoundPreset::class, 'sound_preset_id');
    }

    public function score(): HasOne
    {
        return $this->hasOne(SleepScore::class);
    }
}
