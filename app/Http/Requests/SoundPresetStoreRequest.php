<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SoundPresetStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'is_default' => ['nullable', 'boolean'],
            'layers' => ['required', 'array', 'min:1'],
            'layers.*.global_sound_id' => ['required', 'integer', 'exists:global_sounds,id'],
            'layers.*.volume' => ['required', 'integer', 'min:0', 'max:100'],
            'layers.*.fade_in_seconds' => ['nullable', 'integer', 'min:0', 'max:10'],
            'layers.*.fade_out_seconds' => ['nullable', 'integer', 'min:0', 'max:10'],
        ];
    }
}
