<?php

namespace App\Repositories;

use App\Interfaces\BankRepositoryInterface;
use App\Models\Bank;
use Illuminate\Pagination\LengthAwarePaginator;

class BankRepository implements BankRepositoryInterface
{
    public function all(int $perPage = 15): LengthAwarePaginator
    {
        return Bank::where('status', 'active')
            ->orderBy('name')
            ->paginate($perPage);
    }

    public function findById(int $id): ?Bank
    {
        return Bank::find($id);
    }

    public function findByCode(string $code): ?Bank
    {
        return Bank::where('code', $code)->first();
    }
}
