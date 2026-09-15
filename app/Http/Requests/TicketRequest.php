<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ticket_type' => ['required', 'in:bus,train,grab'],
            'from' => ['required', 'string', 'max:100'],
            'to' => ['required', 'string', 'max:100'],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'return' => ['nullable', 'date', 'after_or_equal:date'],
            'passengers' => ['required', 'integer', 'min:1', 'max:10'],
        ];
    }
}
