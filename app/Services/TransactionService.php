<?php

namespace App\Services;

use App\Interfaces\TransactionRepositoryInterface;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

class TransactionService
{
    public function __construct(
        private readonly TransactionRepositoryInterface $transactionRepository,
    ) {}

    /**
     * Get paginated transactions for a user with filters.
     */
    public function getUserTransactions(User $user, array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->transactionRepository->allForUser($user, $filters, $perPage);
    }

    /**
     * Find a transaction by ID.
     */
    public function getTransactionById(int $id): ?Transaction
    {
        return $this->transactionRepository->findById($id);
    }
}
