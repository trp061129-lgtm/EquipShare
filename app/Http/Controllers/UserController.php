<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        // Validação dos dados do novo administrador
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Criação do utilizador forçando explicitamente o papel de 'admin'
        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'admin', // <-- Força sempre a criação como administrador
        ]);

        return redirect()->route('users.index')->with('success', 'Administrador criado com sucesso!');
    }


    public function show(User $user)
    {
        $user->load(['reservations', 'loans']);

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

    public function update(Request $request, User $user)
    {
        // Garante que o utilizador autenticado só pode atualizar a sua própria conta
        if (Auth::id() !== $user->id) {
            abort(403, 'Ação não autorizada.');
        }

        // Validação dos dados (o email deve ser único, exceto para o próprio ID)
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'], // Password opcional na edição
        ]);

        // Prepara os dados a atualizar
        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];

        // Se preencheu uma nova password, encripta-a e atualiza
        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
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
