<?php

namespace App\Http\Requests;

use App\Models\Report;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'report_type' => ['required', Rule::in(Report::TYPES)],
            'reported_item_id' => ['nullable', 'integer'],
            'reason' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
        ];
    }
}
