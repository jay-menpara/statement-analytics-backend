<?php

namespace App\Interfaces;

use App\Models\Bank;
use Illuminate\Pagination\LengthAwarePaginator;

interface BankRepositoryInterface
{
    public function all(int $perPage = 15): LengthAwarePaginator;

    public function findById(int $id): ?Bank;

    public function findByCode(string $code): ?Bank;
}
