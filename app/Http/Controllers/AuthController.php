<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Auth\Events\Registered;
use App\Http\Requests\AuthRequest;
use App\Http\Requests\RegistrationRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Services\UserService;
use App\Http\Resources\UserResource;

class AuthController extends Controller
{
    protected UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    // API Methods - Authentication for API routes
    public function loginApi(AuthRequest $request)
    {
        $credentials = $request->only('email', 'password');

        // Auth::once valida sem criar sessão (as rotas da API não têm sessão)
        if (Auth::once($credentials)) {
            $user = Auth::user();

            // 2FA: 1.º pedido sem código -> envia o código; 2.º pedido com o código -> devolve o token
            if ($user->two_factor_enabled) {
                if (!$request->filled('code')) {
                    $user->sendTwoFactorCode();

                    return response()->json([
                        'two_factor_required' => true,
                        'message' => 'Foi enviado um código de verificação para o seu email. Repita o pedido com o campo "code".',
                    ], 202);
                }

                if (!$user->verifyTwoFactorCode($request->input('code'))) {
                    return response()->json(['message' => 'Código de verificação inválido ou expirado.'], 422);
                }
            }

            $token = $user->createToken('api');

            return response()->json([
                'token' => $token->plainTextToken,
                'token_type' => 'Bearer',
                'user' => new UserResource(Auth::user()),
            ]);
        }

        return response()->json(['message' => 'Email ou senha inválidos.'], 401);
    }

    public function registerApi(RegistrationRequest $request)
    {
        $validated = $request->validated();

        $user = $this->userService->createUser($validated);

        $token = $user->createToken('api');

        return response()->json([
            'message' => 'Conta criada com sucesso!',
            'user' => new UserResource($user),
            'token' => $token->plainTextToken,
        ], 201);
    }

    // Web Methods - Keep existing functionality
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(AuthRequest $request)
    {
        $credentials = $request->only('email', 'password');

        // Valida as credenciais sem iniciar sessão (pode ainda faltar o 2FA)
        if (!Auth::validate($credentials)) {
            return back()->withErrors([
                'email' => 'As credenciais fornecidas não coincidem com os nossos registos.',
            ])->onlyInput('email');
        }

        $user = User::where('email', $credentials['email'])->first();

        // 2FA ativo: envia o código e pede-o antes de iniciar sessão
        if ($user->two_factor_enabled) {
            $user->sendTwoFactorCode();

            $request->session()->put('two_factor.user_id', $user->id);
            $request->session()->put('two_factor.remember', $request->boolean('remember'));

            return redirect()->route('two-factor.show');
        }

        return $this->completeLogin($request, $user, $request->boolean('remember'));
    }

    // Página onde se introduz o código 2FA
    public function showTwoFactorForm(Request $request)
    {
        if (!$request->session()->has('two_factor.user_id')) {
            return redirect()->route('login');
        }

        return view('auth.two-factor');
    }

    // Verifica o código 2FA e conclui o login
    public function verifyTwoFactor(Request $request)
    {
        $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $user = User::find($request->session()->get('two_factor.user_id'));

        if (!$user) {
            return redirect()->route('login');
        }

        if (!$user->verifyTwoFactorCode($request->input('code'))) {
            return back()->withErrors(['code' => 'Código inválido ou expirado.']);
        }

        $remember = $request->session()->pull('two_factor.remember', false);
        $request->session()->forget('two_factor.user_id');

        return $this->completeLogin($request, $user, $remember);
    }

    // Envia um novo código 2FA
    public function resendTwoFactor(Request $request)
    {
        $user = User::find($request->session()->get('two_factor.user_id'));

        if (!$user) {
            return redirect()->route('login');
        }

        $user->sendTwoFactorCode();

        return back()->with('success', 'Foi enviado um novo código para o seu email.');
    }

    // Inicia a sessão e encaminha conforme o perfil
    private function completeLogin(Request $request, User $user, bool $remember)
    {
        Auth::login($user, $remember);
        $request->session()->regenerate();

        if ($user->isAdmin()) {
            return redirect()->intended(route('dashboard'));
        }

        return redirect()->intended(route('home'));
    }

    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(RegistrationRequest $request)
    {
        $validated = $request->validated();

        $user = $this->userService->createUser($validated);

        // event(new Registered($user));

        Auth::login($user);
        // Nova sessão depois de entrar (evita reutilizar um ID de sessão anterior)
        $request->session()->regenerate();

        return redirect()->route('home')->with('success', 'Conta criada e sessão iniciada com sucesso!');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Sessão terminada com sucesso.');
    }
}
