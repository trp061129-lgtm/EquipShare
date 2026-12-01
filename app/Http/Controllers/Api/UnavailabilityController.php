<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Unavailability;
use App\Http\Requests\UnavailabilityRequest;
use App\Http\Resources\UnavailabilityResource;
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

        return (new UnavailabilityResource($unavailability))->response()->setStatusCode(201);
    }

    public function update(UnavailabilityRequest $request, Unavailability $unavailability): JsonResponse
    {
        $unavailability->update($request->validated());

        return (new UnavailabilityResource($unavailability->fresh()))->response();
    }

    public function destroy(Unavailability $unavailability): JsonResponse
    {
        $unavailability->delete();
        return response()->json(null, 204);
    }
}