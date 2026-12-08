<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Equipment;
use App\Http\Requests\EquipmentRequest;
use App\Http\Resources\EquipmentResource;
use App\Services\EquipmentService;
use Illuminate\Http\JsonResponse;

class EquipmentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Equipment::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('serial_number', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        return EquipmentResource::collection($query->get())->response();
    }

    public function show(Equipment $equipment): JsonResponse
    {
        return (new EquipmentResource($equipment))->response();
    }

    public function store(EquipmentRequest $request): JsonResponse
    {
        // A imagem é enviada como multipart/form-data, no campo 'image'
        $equipment = app(EquipmentService::class)->createEquipment($request->validated(), $request->file('image'));

        return (new EquipmentResource($equipment))->response()->setStatusCode(201);
    }

    public function update(EquipmentRequest $request, Equipment $equipment): JsonResponse
    {
        app(EquipmentService::class)->updateEquipment(
            $equipment,
            $request->validated(),
            $request->file('image'),
            $request->boolean('remove_image')
        );

        return (new EquipmentResource($equipment->fresh()))->response();
    }

    public function destroy(Equipment $equipment): JsonResponse
    {
        app(EquipmentService::class)->deleteEquipment($equipment);
        return response()->json(null, 204);
    }
}