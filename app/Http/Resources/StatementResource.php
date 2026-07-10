<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Statement */
class StatementResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'uuid'                => $this->uuid,
            'statement_name'      => $this->statement_name,
            'statement_month'     => $this->statement_month,
            'statement_year'      => $this->statement_year,
            'currency'            => $this->currency,

            // File information
            'file_name'           => $this->file_name,
            'original_file_name'  => $this->original_file_name,
            'file_extension'      => $this->file_extension,
            'file_size'           => $this->file_size,
            'mime_type'           => $this->mime_type,

            // Status
            'status'              => $this->status?->value,
            'status_label'        => $this->status?->label(),

            // Analytics placeholders (populated later by parser)
            'opening_balance'     => (float) $this->opening_balance,
            'closing_balance'     => (float) $this->closing_balance,
            'total_transactions'  => $this->total_transactions,
            'parsed_at'           => $this->parsed_at?->toIso8601String(),

            'created_at'          => $this->created_at->toIso8601String(),
            'updated_at'          => $this->updated_at->toIso8601String(),

            // Conditional relationships
            'bank'                => new BankResource($this->whenLoaded('bank')),
            'user'                => new UserResource($this->whenLoaded('user')),
        ];
    }
}
