<?php

namespace App\Http\Controllers\Api;

use App\Models\Loan;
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

        return response()->json($query->get());
    }

    public function show(Loan $loan): JsonResponse
    {
        return response()->json($loan);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'serial_number' => 'required|string',
            'borrowed_at' => 'nullable|date',
            'expected_return_at' => 'required|date',
            'status' => 'nullable|string',
            'user_id' => 'nullable|exists:users,id',
        ]);

        $loan = Loan::create($validated);

        return response()->json($loan, 201);
    }

    public function update(Request $request, Loan $loan): JsonResponse
    {
        $validated = $request->validate([
            'serial_number' => 'required|string',
            'borrowed_at' => 'nullable|date',
            'expected_return_at' => 'required|date',
            'status' => 'nullable|string',
        ]);

        $loan->update($validated);

        return response()->json($loan->fresh());
    }

    public function destroy(Loan $loan): JsonResponse
    {
        $loan->delete();
        return response()->json(null, 204);
    }
}