<?php

namespace App\Http\Requests\Transaction;

use Illuminate\Foundation\Http\FormRequest;

class GetTransactionsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'search'           => ['nullable', 'string', 'max:255'],
            'statement_id'     => ['nullable', 'integer', 'exists:statements,id'],
            'category_id'      => ['nullable', 'integer', 'exists:categories,id'],
            'transaction_type' => ['nullable', 'string', 'in:Debit,Credit,debit,credit'],
            'start_date'       => ['nullable', 'date'],
            'end_date'         => ['nullable', 'date', 'after_or_equal:start_date'],
            'min_debit'        => ['nullable', 'numeric', 'min:0'],
            'max_debit'        => ['nullable', 'numeric', 'min:0'],
            'min_credit'       => ['nullable', 'numeric', 'min:0'],
            'max_credit'       => ['nullable', 'numeric', 'min:0'],
            'sort_by'          => ['nullable', 'string', 'in:transaction_date,debit,credit'],
            'sort_dir'         => ['nullable', 'string', 'in:asc,desc,ASC,DESC'],
            'per_page'         => ['nullable', 'integer', 'min:1', 'max:100'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('transaction_type')) {
            $type = strtolower($this->input('transaction_type'));
            if ($type === 'debit') {
                $this->merge(['transaction_type' => 'Debit']);
            } elseif ($type === 'credit') {
                $this->merge(['transaction_type' => 'Credit']);
            }
        }
    }
}
