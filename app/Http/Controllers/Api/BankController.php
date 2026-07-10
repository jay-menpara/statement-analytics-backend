<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BankResource;
use App\Models\Bank;
use App\Services\BankService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BankController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly BankService $bankService,
    ) {}

    /**
     * GET /api/banks
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->query('per_page', 15);
        $banks   = $this->bankService->getAllBanks($perPage);

        return $this->success(
            BankResource::collection($banks)->response()->getData(true),
            'Banks retrieved successfully.'
        );
    }

    /**
     * GET /api/banks/{bank}
     */
    public function show(Bank $bank): JsonResponse
    {
        return $this->success(
            new BankResource($bank),
            'Bank retrieved successfully.'
        );
    }
}
