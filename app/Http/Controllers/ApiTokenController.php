<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApiTokenRequest;
use Illuminate\Http\Request;

// Tokens pessoais da API (Sanctum): cada pessoa cria e revoga os seus
class ApiTokenController extends Controller
{
    public function index(Request $request)
    {
        $tokens = $request->user()->tokens()->latest()->get();

        return view('tokens.index', compact('tokens'));
    }

    // O token só é mostrado uma vez (a base de dados guarda apenas o hash)
    public function store(ApiTokenRequest $request)
    {
        $token = $request->user()->createToken($request->validated()['name']);

        return redirect()->route('tokens.index')
            ->with('plainTextToken', $token->plainTextToken)
            ->with('success', 'Token criado. Copie-o agora: não volta a ser mostrado.');
    }

    public function destroy(Request $request, int $tokenId)
    {
        $token = $request->user()->tokens()->whereKey($tokenId)->firstOrFail();
        $token->delete();

        return redirect()->route('tokens.index')->with('success', "Token «{$token->name}» revogado.");
    }
}
