<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GlobalSoundStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:120'],
            'category' => ['required', Rule::in(['Nature', 'Urban', 'White Noise', 'Fantasy', 'Focus'])],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'audio' => ['required', 'file', 'mimetypes:audio/mpeg,audio/wav,audio/ogg', 'max:15360'],
            'preview' => ['nullable', 'file', 'mimetypes:audio/mpeg,audio/wav,audio/ogg', 'max:4096'],
        ];
    }
}
