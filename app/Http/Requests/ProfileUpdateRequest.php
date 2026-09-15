<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProfileUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'username' => ['required', 'string', 'max:50'],
            'phone' => ['nullable', 'string', 'regex:/^[0-9+\-\s()]+$/'],
            'bio' => ['nullable', 'string'],
            'email_notifications' => ['sometimes', 'boolean'],
            'chat_notifications' => ['sometimes', 'boolean'],
            'push_notifications' => ['sometimes', 'boolean'],
        ];
    }
}
