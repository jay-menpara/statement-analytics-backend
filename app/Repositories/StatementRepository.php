<?php

namespace App\Repositories;

use App\Interfaces\StatementRepositoryInterface;
use App\Models\Statement;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;

class StatementRepository implements StatementRepositoryInterface
{
    /** Columns that may be used as sort keys. */
    private const SORTABLE = ['created_at', 'statement_month', 'statement_year'];

    public function allForUser(User $user, array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $user->statements()->with(['bank']);

        // ── Search ────────────────────────────────────────────────────────
        if (! empty($filters['search'])) {
            $query->where('statement_name', 'like', '%' . $filters['search'] . '%');
        }

        // ── Filters ───────────────────────────────────────────────────────
        if (! empty($filters['bank_id'])) {
            $query->where('bank_id', $filters['bank_id']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['month'])) {
            $query->where('statement_month', $filters['month']);
        }

        if (! empty($filters['year'])) {
            $query->where('statement_year', $filters['year']);
        }

        // ── Sorting ───────────────────────────────────────────────────────
        $sortBy  = in_array($filters['sort_by'] ?? '', self::SORTABLE)
            ? $filters['sort_by']
            : 'created_at';

        $sortDir = strtolower($filters['sort_dir'] ?? 'desc') === 'asc' ? 'asc' : 'desc';

        $query->orderBy($sortBy, $sortDir);

        return $query->paginate($perPage);
    }

    public function findByUuid(string $uuid): ?Statement
    {
        return Statement::with(['bank', 'user'])
            ->where('uuid', $uuid)
            ->first();
    }

    public function findByUuidForUser(string $uuid, User $user): ?Statement
    {
        return Statement::with(['bank'])
            ->where('uuid', $uuid)
            ->where('user_id', $user->id)
            ->first();
    }

    public function create(array $data): Statement
    {
        return Statement::create($data);
    }

    public function update(Statement $statement, array $data): Statement
    {
        $statement->update($data);

        return $statement->fresh(['bank']);
    }

    public function delete(Statement $statement): void
    {
        // Delete the physical file from private storage
        if ($statement->file_path && Storage::disk('local')->exists($statement->file_path)) {
            Storage::disk('local')->delete($statement->file_path);
        }

        // Soft-delete the record (sets deleted_at)
        $statement->delete();
    }
}
