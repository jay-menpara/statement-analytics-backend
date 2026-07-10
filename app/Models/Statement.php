<?php

namespace App\Models;

use App\Enums\StatementStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Statement extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Route Model Binding uses uuid instead of id.
     */
    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    protected $fillable = [
        'uuid',
        'user_id',
        'bank_id',
        'statement_name',
        'statement_month',
        'statement_year',
        'opening_balance',
        'closing_balance',
        'currency',
        'password',
        'file_name',
        'original_file_name',
        'file_path',
        'file_extension',
        'file_size',
        'mime_type',
        'status',
        'total_transactions',
        'parsed_at',
    ];

    protected function casts(): array
    {
        return [
            'status'             => StatementStatus::class,
            'opening_balance'    => 'decimal:2',
            'closing_balance'    => 'decimal:2',
            'total_transactions' => 'integer',
            'file_size'          => 'integer',
            'statement_month'    => 'integer',
            'statement_year'     => 'integer',
            'parsed_at'          => 'datetime',
        ];
    }

    // ──────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function bank(): BelongsTo
    {
        return $this->belongsTo(Bank::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
