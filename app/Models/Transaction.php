<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'statement_id',
        'transaction_date',
        'value_date',
        'description',
        'reference_number',
        'cheque_number',
        'debit',
        'credit',
        'balance',
        'transaction_type',
        'category_id',
        'merchant_name',
        'location',
        'raw_json',
    ];

    protected function casts(): array
    {
        return [
            'transaction_date' => 'date',
            'value_date'       => 'date',
            'debit'            => 'decimal:2',
            'credit'           => 'decimal:2',
            'balance'          => 'decimal:2',
            'raw_json'         => 'array',
        ];
    }

    // ──────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────

    public function statement(): BelongsTo
    {
        return $this->belongsTo(Statement::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
