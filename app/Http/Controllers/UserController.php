<?php

namespace App\Http\Controllers;

use App\Exceptions\Auth0ManagementException;
use App\Http\Requests\UserRequest;
use App\Models\User;
use App\Services\UserAdminService;
use App\Services\UserService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    private const AUTH0_ROLE_WARNING = 'Perfil atualizado no site, mas não foi possível atualizá-lo no Auth0. Será corrigido no próximo login desta pessoa.';

    public function __construct(
        private UserService $users,
        private UserAdminService $admin,
    ) {
    }

    public function index()
    {
        $users = User::orderBy('name')->paginate(15);
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    // O administrador cria a conta com o perfil; a pessoa entra depois pelo Auth0 com este email
    public function store(UserRequest $request)
    {
        $validated = $request->validated();

        $this->users->createUser($validated, $validated['role']);

        return redirect()->route('users.index')
            ->with('success', "Conta criada. {$validated['name']} entra pelo Auth0 com o email {$validated['email']}.");
    }

    public function show(User $user)
    {
        $user->load(['reservations.equipment', 'reservations.loan', 'loans.equipment']);

        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $this->authorizeEdit($user);

        return view('users.edit', compact('user'));
    }

    public function update(UserRequest $request, User $user)
    {
        $this->authorizeEdit($user);

        $validated = $request->validated();
        $warning = null;

        // Primeiro o perfil (pode ser recusado: último administrador), depois os dados
        if (array_key_exists('role', $validated) && !$this->admin->changeRole($user, $validated['role'])) {
            $warning = self::AUTH0_ROLE_WARNING;
        }

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        $redirect = Auth::id() === $user->id
            ? redirect()->route('home')->with('success', 'Perfil atualizado com sucesso!')
            : redirect()->route('users.index')->with('success', "Conta de {$user->name} atualizada.");

        return $warning ? $redirect->with('warning', $warning) : $redirect;
    }

    public function destroy(User $user)
    {
        try {
            $this->admin->delete(Auth::user(), $user);
        } catch (ValidationException $e) {
            return back()->with('error', collect($e->errors())->flatten()->first());
        } catch (Auth0ManagementException $e) {
            Log::warning('Não foi possível apagar a conta no Auth0', ['user_id' => $user->id, 'message' => $e->getMessage()]);

            return back()->with('error', 'Não foi possível apagar a conta no Auth0. A conta não foi removida; tente de novo.');
        }

        return redirect()->route('users.index')->with('success', 'Conta apagada.');
    }

    // Cada pessoa edita o próprio perfil; o administrador edita qualquer conta
    private function authorizeEdit(User $user): void
    {
        if (Auth::id() !== $user->id && !Auth::user()->isAdmin()) {
            abort(403, 'Ação não autorizada.');
        }
    }
}
