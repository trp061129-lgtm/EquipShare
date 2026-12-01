<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Http\Requests\ReservationRequest;
use App\Http\Resources\ReservationResource;
use Illuminate\Http\JsonResponse;

class ReservationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Reservation::query();

        // Utilizadores comuns só veem as suas reservas
        if (!$request->user()->isAdmin()) {
            $query->where('user_id', $request->user()->id);
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('serial_number', 'LIKE', "%{$search}%");
            });
        }

        return ReservationResource::collection($query->get())->response();
    }

    public function show(Request $request, Reservation $reservation): JsonResponse
    {
        if (!$request->user()->isAdmin() && (int) $reservation->user_id !== $request->user()->id) {
            abort(403);
        }

        return (new ReservationResource($reservation))->response();
    }

    public function store(ReservationRequest $request): JsonResponse
    {
        $data = $request->validated();

        if ($request->user()->isAdmin()) {
            $data['user_id'] ??= $request->user()->id;
            $data['status'] ??= 'pending';
        } else {
            // Um utilizador comum só reserva para si e o pedido fica sempre pendente
            $data['user_id'] = $request->user()->id;
            $data['status'] = 'pending';
        }

        $reservation = Reservation::create($data);

        return (new ReservationResource($reservation))->response()->setStatusCode(201);
    }

    public function update(ReservationRequest $request, Reservation $reservation): JsonResponse
    {
        $reservation->update($request->validated());

        return (new ReservationResource($reservation->fresh()))->response();
    }

    public function destroy(Reservation $reservation): JsonResponse
    {
        $reservation->delete();
        return response()->json(null, 204);
    }
}