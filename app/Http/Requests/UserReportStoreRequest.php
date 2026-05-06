<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserReportStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'username' => trim((string) $this->input('username')),
            'email' => trim((string) $this->input('email')),
            'message' => trim((string) $this->input('message')),
            'source' => trim((string) ($this->input('source') ?: 'in_app')),
        ]);
    }

    public function rules(): array
    {
        return [
            'username' => ['required', 'string', 'min:3', 'max:60'],
            'email' => ['required', 'email', 'max:255'],
            'message' => ['required', 'string', 'min:10', 'max:2500'],
            'source' => ['required', Rule::in(['in_app', 'inactive_login'])],
        ];
    }
}
