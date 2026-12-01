<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Devolution;
use App\Http\Requests\DevolutionRequest;
use App\Http\Resources\DevolutionResource;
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

        return DevolutionResource::collection($query->get())->response();
    }

    public function show(Devolution $devolution): JsonResponse
    {
        return (new DevolutionResource($devolution))->response();
    }

    public function store(DevolutionRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['received_by_user_id'] ??= $request->user()->id;

        $devolution = Devolution::create($data);

        return (new DevolutionResource($devolution))->response()->setStatusCode(201);
    }

    public function update(DevolutionRequest $request, Devolution $devolution): JsonResponse
    {
        $devolution->update($request->validated());

        return (new DevolutionResource($devolution->fresh()))->response();
    }

    public function destroy(Devolution $devolution): JsonResponse
    {
        $devolution->delete();
        return response()->json(null, 204);
    }
}