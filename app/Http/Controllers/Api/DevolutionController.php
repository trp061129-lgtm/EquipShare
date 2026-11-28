<?php

namespace App\Http\Controllers\Api;

use App\Models\Devolution;
use Illuminate\Http\JsonResponse;

class DevolutionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Devolution::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->whereHas('loan', function($l) use ($search) {
                    $l->whereHas('equipment', function($eq) use ($search) {
                        $eq->where('name', 'LIKE', "%{$search}%");
                    });
                });
            });
        }

        return response()->json($query->get());
    }

    public function show(Devolution $devolution): JsonResponse
    {
        return response()->json($devolution);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'loan_id' => 'required|exists:loans,id',
            'returned_at' => 'nullable|date',
            'condition_on_return' => 'required|string',
            'observations' => 'nullable|string',
            'received_by_user_id' => 'nullable|exists:users,id',
        ]);

        $devolution = Devolution::create($validated);

        return response()->json($devolution, 201);
    }

    public function update(Request $request, Devolution $devolution): JsonResponse
    {
        $validated = $request->validate([
            'loan_id' => 'required|exists:loans,id',
            'returned_at' => 'nullable|date',
            'condition_on_return' => 'required|string',
            'observations' => 'nullable|string',
            'received_by_user_id' => 'nullable|exists:users,id',
        ]);

        $devolution->update($validated);

        return response()->json($devolution->fresh());
    }

    public function destroy(Devolution $devolution): JsonResponse
    {
        $devolution->delete();
        return response()->json(null, 204);
    }
}