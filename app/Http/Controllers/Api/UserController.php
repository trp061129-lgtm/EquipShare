<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\UserRequest;
use App\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        return UserResource::collection(User::where('email', '!=', $request->user()->email)->get())->response();
    }

    public function show(User $user): JsonResponse
    {
        return (new UserResource($user))->response();
    }

    public function store(UserRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'user',
        ]);

        return (new UserResource($user))->response()->setStatusCode(201);
    }

    public function update(UserRequest $request, User $user): JsonResponse
    {
        if ($user->id !== $request->user()->id && !$request->user()->isAdmin()) {
            abort(403);
        }

        $validated = $request->validated();

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        // Ativar/desativar a verificação em dois passos
        if (array_key_exists('two_factor_enabled', $validated)) {
            $data['two_factor_enabled'] = $validated['two_factor_enabled'];
        }

        $user->update($data);

        return (new UserResource($user->fresh()))->response();
    }

    public function destroy(Request $request, User $user): JsonResponse
    {
        if ($user->id !== $request->user()->id && !$request->user()->isAdmin()) {
            abort(403);
        }

        $user->delete();
        return response()->json(null, 204);
    }
}