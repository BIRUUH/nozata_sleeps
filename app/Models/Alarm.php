<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Alarm extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'label',
        'wake_time',
        'smart_window_start',
        'smart_window_end',
        'max_snooze',
        'alarm_sound',
        'is_active',
        'days',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'days' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
