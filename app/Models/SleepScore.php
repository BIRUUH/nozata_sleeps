<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SleepScore extends Model
{
    use HasFactory;

    protected $fillable = [
        'sleep_session_id',
        'user_id',
        'score',
        'category',
        'duration_component',
        'consistency_component',
        'disturbance_component',
        'subjective_component',
        'streak_component',
        'weekly_comparison_percent',
        'insight',
    ];

    public function session(): BelongsTo
    {
        return $this->belongsTo(SleepSession::class, 'sleep_session_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
