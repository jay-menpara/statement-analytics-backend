<?php

namespace App\Repositories;

use App\Interfaces\TransactionRepositoryInterface;
use App\Models\Statement;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class TransactionRepository implements TransactionRepositoryInterface
{
    private const SORTABLE = ['transaction_date', 'debit', 'credit'];

    public function allForUser(User $user, array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $user->transactions()->with(['category', 'statement']);

        // ── Search ────────────────────────────────────────────────────────
        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', '%' . $search . '%')
                  ->orWhere('merchant_name', 'like', '%' . $search . '%');
            });
        }

        // ── Filters ───────────────────────────────────────────────────────
        if (! empty($filters['statement_id'])) {
            $query->where('statement_id', $filters['statement_id']);
        }

        if (! empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (! empty($filters['transaction_type'])) {
            $query->where('transaction_type', $filters['transaction_type']);
        }

        if (! empty($filters['start_date'])) {
            $query->whereDate('transaction_date', '>=', $filters['start_date']);
        }

        if (! empty($filters['end_date'])) {
            $query->whereDate('transaction_date', '<=', $filters['end_date']);
        }

        if (isset($filters['min_debit'])) {
            $query->where('debit', '>=', $filters['min_debit']);
        }

        if (isset($filters['max_debit'])) {
            $query->where('debit', '<=', $filters['max_debit']);
        }

        if (isset($filters['min_credit'])) {
            $query->where('credit', '>=', $filters['min_credit']);
        }

        if (isset($filters['max_credit'])) {
            $query->where('credit', '<=', $filters['max_credit']);
        }

        // ── Sorting ───────────────────────────────────────────────────────
        $sortBy = in_array($filters['sort_by'] ?? '', self::SORTABLE)
            ? $filters['sort_by']
            : 'transaction_date';

        $sortDir = strtolower($filters['sort_dir'] ?? 'desc') === 'asc' ? 'asc' : 'desc';

        $query->orderBy($sortBy, $sortDir)->orderBy('id', 'desc');

        return $query->paginate($perPage);
    }

    public function allForStatement(Statement $statement, int $perPage = 30): LengthAwarePaginator
    {
        return $statement->transactions()
            ->with(['category'])
            ->orderBy('transaction_date')
            ->paginate($perPage);
    }

    public function findById(int $id): ?Transaction
    {
        return Transaction::with(['category', 'statement'])->find($id);
    }

    public function create(array $data): Transaction
    {
        return Transaction::create($data);
    }

    public function bulkCreate(Statement $statement, array $transactions): void
    {
        DB::transaction(function () use ($statement, $transactions) {
            $statement->transactions()->createMany($transactions);
            $statement->update([
                'total_transactions' => $statement->transactions()->count(),
            ]);
        });
    }
}
