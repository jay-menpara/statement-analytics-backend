<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Bank */
class BankResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'name'       => $this->name,
            'short_name' => $this->short_name,
            'code'       => $this->code,
            'logo'       => $this->logo,
            'country'    => $this->country,
            'currency'   => $this->currency,
            'status'     => $this->status,
            'created_at' => $this->created_at->toIso8601String(),
        ];
    }
}
