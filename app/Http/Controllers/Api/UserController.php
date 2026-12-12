<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\Auth0ManagementException;
use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\UserAdminService;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    public function __construct(
        private UserService $users,
        private UserAdminService $admin,
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        return UserResource::collection(User::where('email', '!=', $request->user()->email)->get())->response();
    }

    public function show(User $user): JsonResponse
    {
        return (new UserResource($user))->response();
    }

    // Só administradores (rota protegida); sem "role" a conta é de Utilizador
    public function store(UserRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $user = $this->users->createUser($validated, $validated['role'] ?? 'user');

        return (new UserResource($user))->response()->setStatusCode(201);
    }

    public function update(UserRequest $request, User $user): JsonResponse
    {
        if ($user->id !== $request->user()->id && !$request->user()->isAdmin()) {
            abort(403);
        }

        $validated = $request->validated();
        $extra = [];

        if (array_key_exists('role', $validated) && !$this->admin->changeRole($user, $validated['role'])) {
            $extra['warning'] = 'Perfil atualizado no site, mas não foi possível atualizá-lo no Auth0. Será corrigido no próximo login desta pessoa.';
        }

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        return (new UserResource($user->fresh()))->additional($extra)->response();
    }

    // Só administradores (rota protegida): apaga no Auth0 e depois no site
    public function destroy(Request $request, User $user): JsonResponse
    {
        try {
            $this->admin->delete($request->user(), $user);
        } catch (Auth0ManagementException $e) {
            Log::warning('Não foi possível apagar a conta no Auth0', ['user_id' => $user->id, 'message' => $e->getMessage()]);

            return response()->json(['message' => 'Não foi possível apagar a conta no Auth0. A conta não foi removida; tente de novo.'], 502);
        }

        return response()->json(null, 204);
    }
}
