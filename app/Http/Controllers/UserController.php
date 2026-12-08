<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Requests\UserRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('name')->paginate(15);
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(UserRequest $request)
    {
        $validated = $request->validated();

        // O administrador escolhe o perfil: Administrador ou Gestor/Técnico
        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        $label = $validated['role'] === 'manager' ? 'Gestor/Técnico' : 'Administrador';

        return redirect()->route('users.index')->with('success', "{$label} criado com sucesso!");
    }


    public function show(User $user)
    {
        $user->load(['reservations.equipment', 'reservations.loan', 'loans.equipment']);

        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        // Garante que o utilizador autenticado só pode aceder à sua própria página de edição
        if (Auth::id() !== $user->id) {
            abort(403, 'Ação não autorizada.');
        }

        return view('users.edit', compact('user'));
    }

    public function update(UserRequest $request, User $user)
    {
        // Garante que o utilizador autenticado só pode atualizar a sua própria conta
        if (Auth::id() !== $user->id) {
            abort(403, 'Ação não autorizada.');
        }

        $validated = $request->validated();

        // Prepara os dados a atualizar
        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];

        // Se preencheu uma nova password, encripta-a e atualiza
        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        // Ativar/desativar a verificação em dois passos
        if (array_key_exists('two_factor_enabled', $validated)) {
            $data['two_factor_enabled'] = $validated['two_factor_enabled'];
        }

        $user->update($data);

        return redirect()->route('home')->with('success', 'Perfil atualizado com sucesso!');
    }


    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')->with('success', 'Utilizador eliminado com sucesso.');
    }
}
