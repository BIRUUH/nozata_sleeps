<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SleepSessionStartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'sound_preset_id' => ['nullable', 'integer', 'exists:user_sound_presets,id'],
            'mood_before' => ['nullable', 'string', 'max:20'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
