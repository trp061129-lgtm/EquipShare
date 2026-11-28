<?php

namespace App\Http\Controllers\Api;

use App\Models\Unavailability;
use Illuminate\Http\JsonResponse;

class UnavailabilityController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Unavailability::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->whereHas('equipment', function($eq) use ($search) {
                    $eq->where('name', 'LIKE', "%{$search}%");
                });
            });
        }

        return response()->json($query->get());
    }

    public function show(Unavailability $unavailability): JsonResponse
    {
        return response()->json($unavailability);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'equipment_id' => 'required|exists:equipment,id',
            'reason' => 'required|string|max:255',
            'scheduled_start_date' => 'nullable|date',
            'scheduled_end_date' => 'nullable|date|after:scheduled_start_date',
            'actual_start_date' => 'nullable|date',
            'actual_end_date' => 'nullable|date',
            'status' => 'nullable|string',
        ]);

        $unavailability = Unavailability::create($validated);

        return response()->json($unavailability, 201);
    }

    public function update(Request $request, Unavailability $unavailability): JsonResponse
    {
        $validated = $request->validate([
            'equipment_id' => 'required|exists:equipment,id',
            'reason' => 'required|string|max:255',
            'scheduled_start_date' => 'nullable|date',
            'scheduled_end_date' => 'nullable|date|after:scheduled_start_date',
            'actual_start_date' => 'nullable|date',
            'actual_end_date' => 'nullable|date',
            'status' => 'nullable|string',
        ]);

        $unavailability->update($validated);

        return response()->json($unavailability->fresh());
    }

    public function destroy(Unavailability $unavailability): JsonResponse
    {
        $unavailability->delete();
        return response()->json(null, 204);
    }
}