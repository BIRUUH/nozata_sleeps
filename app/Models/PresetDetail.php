<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PresetDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_sound_preset_id',
        'global_sound_id',
        'layer_order',
        'volume',
        'fade_in_seconds',
        'fade_out_seconds',
    ];

    public function preset(): BelongsTo
    {
        return $this->belongsTo(UserSoundPreset::class, 'user_sound_preset_id');
    }

    public function sound(): BelongsTo
    {
        return $this->belongsTo(GlobalSound::class, 'global_sound_id');
    }
}
