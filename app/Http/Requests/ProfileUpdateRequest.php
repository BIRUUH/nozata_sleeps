<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $user = $this->user();

        return [
            'name' => ['required', 'string', 'max:120'],
            'username' => [
                'required',
                'string',
                'min:4',
                'max:40',
                'alpha_dash',
                Rule::unique('users', 'username')->ignore($user?->id),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user?->id),
            ],
            'daily_sleep_target_minutes' => ['required', 'integer', 'min:1', 'max:720'],
            'notification_enabled' => ['required', 'boolean'],
            'theme_preference' => ['required', Rule::in(['dark', 'light'])],
            'auto_start_default_sound' => ['required', 'boolean'],
            'default_sound_preset_id' => ['nullable', 'integer', 'exists:user_sound_presets,id'],
        ];
    }
}
