<?php

namespace App\Interfaces;

use App\Models\Statement;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

interface TransactionRepositoryInterface
{
    /**
     * Get paginated transactions for a user with filters.
     *
     * @param User $user
     * @param array{
     *   search?: string,
     *   statement_id?: int,
     *   category_id?: int,
     *   transaction_type?: string,
     *   start_date?: string,
     *   end_date?: string,
     *   min_debit?: float,
     *   max_debit?: float,
     *   min_credit?: float,
     *   max_credit?: float,
     *   sort_by?: string,
     *   sort_dir?: string,
     * } $filters
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function allForUser(User $user, array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function allForStatement(Statement $statement, int $perPage = 30): LengthAwarePaginator;

    public function findById(int $id): ?Transaction;

    public function create(array $data): Transaction;

    public function bulkCreate(Statement $statement, array $transactions): void;
}
