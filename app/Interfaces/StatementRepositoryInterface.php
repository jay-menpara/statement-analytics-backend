<?php

namespace App\Interfaces;

use App\Models\Statement;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

interface StatementRepositoryInterface
{
    /**
     * @param array{
     *   search?: string,
     *   bank_id?: int,
     *   status?: string,
     *   month?: int,
     *   year?: int,
     *   sort_by?: string,
     *   sort_dir?: string,
     * } $filters
     */
    public function allForUser(User $user, array $filters = [], int $perPage = 15): LengthAwarePaginator;

    public function findByUuid(string $uuid): ?Statement;

    public function findByUuidForUser(string $uuid, User $user): ?Statement;

    public function create(array $data): Statement;

    public function update(Statement $statement, array $data): Statement;

    public function delete(Statement $statement): void;
}
