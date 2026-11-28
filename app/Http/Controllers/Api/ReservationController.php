<?php

namespace App\Http\Controllers\Api;

use App\Models\Reservation;
use Illuminate\Http\JsonResponse;

class ReservationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Reservation::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('serial_number', 'LIKE', "%{$search}%");
            });
        }

        return response()->json($query->get());
    }

    public function show(Reservation $reservation): JsonResponse
    {
        return response()->json($reservation);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'serial_number' => 'required|string',
            'requested_start_date' => 'required|date',
            'requested_end_date' => 'required|date|after:requested_start_date',
            'status' => 'nullable|string',
            'notes' => 'nullable|string',
            'user_id' => 'nullable|exists:users,id',
        ]);

        $reservation = Reservation::create($validated);

        return response()->json($reservation, 201);
    }

    public function update(Request $request, Reservation $reservation): JsonResponse
    {
        $validated = $request->validate([
            'serial_number' => 'required|string',
            'requested_start_date' => 'required|date',
            'requested_end_date' => 'required|date|after:requested_start_date',
            'status' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $reservation->update($validated);

        return response()->json($reservation->fresh());
    }

    public function destroy(Reservation $reservation): JsonResponse
    {
        $reservation->delete();
        return response()->json(null, 204);
    }
}