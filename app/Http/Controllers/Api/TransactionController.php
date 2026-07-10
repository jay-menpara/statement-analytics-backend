<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Transaction\GetTransactionsRequest;
use App\Http\Resources\TransactionResource;
use App\Models\Transaction;
use App\Services\TransactionService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly TransactionService $transactionService,
    ) {}

    /**
     * GET /api/transactions
     *
     * List all transactions for the authenticated user (paginated with filters).
     */
    public function index(GetTransactionsRequest $request): JsonResponse
    {
        $perPage = (int) $request->input('per_page', 15);
        $filters = $request->validated();

        $transactions = $this->transactionService->getUserTransactions(
            $request->user(),
            $filters,
            $perPage
        );

        return $this->success(
            TransactionResource::collection($transactions)->response()->getData(true),
            'Transactions retrieved successfully.'
        );
    }

    /**
     * GET /api/transactions/{transaction}
     *
     * Retrieve a single transaction owned by the authenticated user.
     */
    public function show(Request $request, Transaction $transaction): JsonResponse
    {
        $this->authorize('view', $transaction);

        return $this->success(
            new TransactionResource($transaction->load(['category', 'statement'])),
            'Transaction retrieved successfully.'
        );
    }
}
