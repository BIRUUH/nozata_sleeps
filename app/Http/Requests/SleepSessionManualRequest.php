<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SleepSessionManualRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'started_at' => ['required', 'date'],
            'ended_at' => ['required', 'date', 'after:started_at'],
            'disturbance_count' => ['nullable', 'integer', 'min:0', 'max:30'],
            'mood_before' => ['nullable', 'string', 'max:20'],
            'mood_after' => ['nullable', 'string', 'max:20'],
            'subjective_rating' => ['nullable', 'integer', 'min:1', 'max:10'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'sound_preset_id' => ['nullable', 'integer', 'exists:user_sound_presets,id'],
        ];
    }
}
