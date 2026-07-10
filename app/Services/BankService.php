<?php

namespace App\Services;

use App\Interfaces\BankRepositoryInterface;
use App\Models\Bank;
use Illuminate\Pagination\LengthAwarePaginator;

class BankService
{
    public function __construct(
        private readonly BankRepositoryInterface $bankRepository,
    ) {}

    public function getAllBanks(int $perPage = 15): LengthAwarePaginator
    {
        return $this->bankRepository->all($perPage);
    }

    public function getBankById(int $id): ?Bank
    {
        return $this->bankRepository->findById($id);
    }
}
