<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SleepSessionStopRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'disturbance_count' => ['nullable', 'integer', 'min:0', 'max:30'],
            'mood_after' => ['nullable', 'string', 'max:20'],
            'subjective_rating' => ['nullable', 'integer', 'min:1', 'max:10'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
