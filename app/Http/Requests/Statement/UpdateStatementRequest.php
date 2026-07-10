<?php

namespace App\Http\Requests\Statement;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStatementRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Fine-grained authorization is handled by the Policy in the controller.
        return true;
    }

    public function rules(): array
    {
        return [
            'statement_name'  => ['sometimes', 'required', 'string', 'max:255'],
            'statement_month' => ['sometimes', 'nullable', 'integer', 'between:1,12'],
            'statement_year'  => [
                'sometimes',
                'nullable',
                'integer',
                'min:2000',
                'max:' . now()->year,
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'statement_name.required'  => 'Statement name cannot be empty.',
            'statement_month.between'  => 'Statement month must be between 1 and 12.',
            'statement_year.max'       => 'Statement year cannot be in the future.',
        ];
    }
}
