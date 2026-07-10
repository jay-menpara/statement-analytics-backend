<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Transaction */
class TransactionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'statement_id'     => $this->statement_id,
            'transaction_date' => $this->transaction_date?->toDateString(),
            'value_date'       => $this->value_date?->toDateString(),
            'description'      => $this->description,
            'reference_number' => $this->reference_number,
            'cheque_number'    => $this->cheque_number,
            'debit'            => (float) $this->debit,
            'credit'           => (float) $this->credit,
            'balance'          => (float) $this->balance,
            'transaction_type' => $this->transaction_type,
            'merchant_name'    => $this->merchant_name,
            'location'         => $this->location,
            'category_id'      => $this->category_id,
            'raw_json'         => $this->raw_json,
            'created_at'       => $this->created_at->toIso8601String(),
            'updated_at'       => $this->updated_at->toIso8601String(),

            // Conditional relations
            'category'         => new CategoryResource($this->whenLoaded('category')),
            'statement'        => new StatementResource($this->whenLoaded('statement')),
        ];
    }
}
