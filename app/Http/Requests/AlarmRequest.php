<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AlarmRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'wake_time' => $this->normalizeTime($this->input('wake_time')),
            'smart_window_start' => $this->normalizeTime($this->input('smart_window_start')),
            'smart_window_end' => $this->normalizeTime($this->input('smart_window_end')),
        ]);
    }

    public function rules(): array
    {
        return [
            'label' => ['required', 'string', 'max:100'],
            'wake_time' => ['required', 'date_format:H:i'],
            'smart_window_start' => ['nullable', 'date_format:H:i'],
            'smart_window_end' => ['nullable', 'date_format:H:i'],
            'max_snooze' => ['required', 'integer', 'min:0', 'max:10'],
            'alarm_sound' => ['nullable', 'string', 'max:512'],
            'is_active' => ['nullable', 'boolean'],
            'days' => ['nullable', 'array'],
            'days.*' => ['integer', 'between:0,6'],
        ];
    }

    private function normalizeTime(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $time = trim((string) $value);
        if ($time === '') {
            return null;
        }

        if (preg_match('/^\d{2}:\d{2}:\d{2}$/', $time) === 1) {
            return substr($time, 0, 5);
        }

        return $time;
    }
}
