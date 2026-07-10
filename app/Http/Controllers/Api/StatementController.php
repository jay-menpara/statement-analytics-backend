<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Statement\StoreStatementRequest;
use App\Http\Requests\Statement\UpdateStatementRequest;
use App\Http\Resources\StatementResource;
use App\Models\Statement;
use App\Services\StatementService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StatementController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly StatementService $statementService,
    ) {}

    /**
     * GET /api/statements
     *
     * Paginated list with search, filters, and sorting.
     *
     * Query params:
     *   search, bank_id, status, month, year,
     *   sort_by (created_at|statement_month|statement_year),
     *   sort_dir (asc|desc), per_page (max 100)
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = min((int) $request->query('per_page', 15), 100);

        $filters = $request->only([
            'search',
            'bank_id',
            'status',
            'month',
            'year',
            'sort_by',
            'sort_dir',
        ]);

        $statements = $this->statementService->getUserStatements(
            $request->user(),
            $filters,
            $perPage
        );

        return $this->success(
            StatementResource::collection($statements)->response()->getData(true),
            'Statements retrieved successfully.'
        );
    }

    /**
     * POST /api/statements
     *
     * Upload a new bank statement file.
     */
    public function store(StoreStatementRequest $request): JsonResponse
    {
        $statement = $this->statementService->uploadStatement(
            $request->user(),
            $request->validated(),
            $request->file('file')
        );

        return $this->created(
            new StatementResource($statement->load('bank')),
            'Statement uploaded successfully.'
        );
    }

    /**
     * GET /api/statements/{statement}
     *
     * Returns full statement details including bank, file, and status info.
     * Route Model Binding resolves by uuid.
     */
    public function show(Request $request, Statement $statement): JsonResponse
    {
        $this->authorize('view', $statement);

        return $this->success(
            new StatementResource($statement->loadMissing('bank')),
            'Statement retrieved successfully.'
        );
    }

    /**
     * PATCH /api/statements/{statement}
     *
     * Update only: statement_name, statement_month, statement_year.
     * Bank, file, status, and user are immutable via this endpoint.
     */
    public function update(UpdateStatementRequest $request, Statement $statement): JsonResponse
    {
        $this->authorize('update', $statement);

        $updated = $this->statementService->updateStatement(
            $statement,
            $request->validated()
        );

        return $this->success(
            new StatementResource($updated->loadMissing('bank')),
            'Statement updated successfully.'
        );
    }

    /**
     * DELETE /api/statements/{statement}
     *
     * Soft-deletes the record and removes the physical file from storage.
     */
    public function destroy(Request $request, Statement $statement): JsonResponse
    {
        $this->authorize('delete', $statement);

        $this->statementService->deleteStatement($statement);

        return $this->success(null, 'Statement deleted successfully.');
    }
}
