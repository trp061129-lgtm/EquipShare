<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Unavailability;
use App\Http\Requests\UnavailabilityRequest;
use App\Http\Resources\UnavailabilityResource;
use App\Services\EquipmentService;
use Illuminate\Http\JsonResponse;

class UnavailabilityController extends Controller
{
    public function __construct(private EquipmentService $equipmentService)
    {
    }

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

        return UnavailabilityResource::collection($query->get())->response();
    }

    public function show(Unavailability $unavailability): JsonResponse
    {
        return (new UnavailabilityResource($unavailability))->response();
    }

    public function store(UnavailabilityRequest $request): JsonResponse
    {
        $data = $request->validated();

        $unavailability = Unavailability::create($data);
        $this->equipmentService->refreshStatus($unavailability->equipment);

        return (new UnavailabilityResource($unavailability))->response()->setStatusCode(201);
    }

    public function update(UnavailabilityRequest $request, Unavailability $unavailability): JsonResponse
    {
        // O equipamento de uma indisponibilidade não muda depois de criada
        $unavailability->update($request->safe()->except(['serial_number']));
        $this->equipmentService->refreshStatus($unavailability->equipment);

        return (new UnavailabilityResource($unavailability->fresh()))->response();
    }

    public function destroy(Unavailability $unavailability): JsonResponse
    {
        $equipment = $unavailability->equipment;
        $unavailability->delete();
        $this->equipmentService->refreshStatus($equipment);

        return response()->json(null, 204);
    }
}