<?php

namespace App\Http\Requests\Statement;

use Illuminate\Foundation\Http\FormRequest;

class StoreStatementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'bank_id'         => ['nullable', 'integer', 'exists:banks,id'],
            'statement_name'  => ['required', 'string', 'max:255'],
            'statement_month' => ['nullable', 'integer', 'between:1,12'],
            'statement_year'  => [
                'nullable',
                'integer',
                'min:2000',
                'max:' . now()->year,           // current year or any past year
            ],
            'currency'        => ['nullable', 'string', 'size:3'],
            'password'        => ['nullable', 'string', 'max:255'],
            'file'            => [
                'required',
                'file',
                'mimes:pdf,csv,xls,xlsx',       // PDF, CSV, XLS, XLSX
                'max:20480',                     // 20 MB
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'statement_name.required'  => 'Statement name is required.',
            'statement_month.between'  => 'Statement month must be between 1 and 12.',
            'statement_year.max'       => 'Statement year cannot be in the future.',
            'bank_id.exists'           => 'The selected bank does not exist.',
            'file.required'            => 'A statement file must be uploaded.',
            'file.mimes'               => 'Only PDF, CSV, XLS, or XLSX files are accepted.',
            'file.max'                 => 'The file size must not exceed 20 MB.',
        ];
    }
}
