<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Loan;
use App\Http\Requests\LoanRequest;
use App\Http\Resources\LoanResource;
use App\Services\LoanService;
use Illuminate\Http\JsonResponse;

class LoanController extends Controller
{
    public function __construct(private LoanService $loanService)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $query = Loan::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->whereHas('equipment', function($eq) use ($search) {
                    $eq->where('name', 'LIKE', "%{$search}%")
                        ->orWhere('serial_number', 'LIKE', "%{$search}%");
                });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        return LoanResource::collection($query->get())->response();
    }

    public function show(Loan $loan): JsonResponse
    {
        return (new LoanResource($loan))->response();
    }

    public function store(LoanRequest $request): JsonResponse
    {
        // O serviço verifica se o equipamento está livre e atualiza o seu estado
        $loan = $this->loanService->createLoan($request->validated());

        return (new LoanResource($loan))->response()->setStatusCode(201);
    }

    public function update(LoanRequest $request, Loan $loan): JsonResponse
    {
        $loan = $this->loanService->updateLoan($loan, $request->validated());

        return (new LoanResource($loan))->response();
    }

    public function destroy(Loan $loan): JsonResponse
    {
        $this->loanService->deleteLoan($loan);
        return response()->json(null, 204);
    }
}