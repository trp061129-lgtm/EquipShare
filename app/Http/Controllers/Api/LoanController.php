<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Loan;
use App\Http\Requests\LoanRequest;
use App\Http\Resources\LoanResource;
use Illuminate\Http\JsonResponse;

class LoanController extends Controller
{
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
        $data = $request->validated();
        $data['status'] ??= 'active';

        $loan = Loan::create($data);

        return (new LoanResource($loan))->response()->setStatusCode(201);
    }

    public function update(LoanRequest $request, Loan $loan): JsonResponse
    {
        $loan->update($request->validated());

        return (new LoanResource($loan->fresh()))->response();
    }

    public function destroy(Loan $loan): JsonResponse
    {
        $loan->delete();
        return response()->json(null, 204);
    }
}