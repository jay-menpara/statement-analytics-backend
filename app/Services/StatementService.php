<?php

namespace App\Services;

use App\Enums\StatementStatus;
use App\Interfaces\StatementRepositoryInterface;
use App\Models\Statement;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class StatementService
{
    public function __construct(
        private readonly StatementRepositoryInterface $statementRepository,
    ) {}

    /**
     * Paginated, filtered, sorted list of the user's statements.
     */
    public function getUserStatements(User $user, array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->statementRepository->allForUser($user, $filters, $perPage);
    }

    public function getStatementByUuid(string $uuid): ?Statement
    {
        return $this->statementRepository->findByUuid($uuid);
    }

    public function getStatementByUuidForUser(string $uuid, User $user): ?Statement
    {
        return $this->statementRepository->findByUuidForUser($uuid, $user);
    }

    /**
     * Store the uploaded file under private storage and persist the record.
     *
     * Storage path: storage/app/statements/{user_id}/{uuid}.{ext}
     */
    public function uploadStatement(User $user, array $validated, UploadedFile $file): Statement
    {
        $uuid       = Str::uuid()->toString();
        $extension  = strtolower($file->getClientOriginalExtension());
        $storedName = "{$uuid}.{$extension}";
        $directory  = "statements/{$user->id}";

        $filePath = $file->storeAs($directory, $storedName, 'local');

        $data = array_merge($validated, [
            'uuid'               => $uuid,
            'user_id'            => $user->id,
            'status'             => StatementStatus::Uploaded->value,
            'file_name'          => $storedName,
            'original_file_name' => $file->getClientOriginalName(),
            'file_path'          => $filePath,
            'file_extension'     => $extension,
            'file_size'          => $file->getSize(),
            'mime_type'          => $file->getMimeType(),
        ]);

        unset($data['file']);

        return $this->statementRepository->create($data);
    }

    /**
     * Update only the permitted metadata fields.
     * Bank, file, status, and user cannot be changed via this method.
     */
    public function updateStatement(Statement $statement, array $validated): Statement
    {
        return $this->statementRepository->update($statement, $validated);
    }

    /**
     * Soft-delete the statement and remove its file from storage.
     */
    public function deleteStatement(Statement $statement): void
    {
        $this->statementRepository->delete($statement);
    }
}
