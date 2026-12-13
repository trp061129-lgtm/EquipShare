<?php

namespace App\Http\Controllers;

use App\Exceptions\Auth0LoginRefused;
use App\Exceptions\Auth0ManagementException;
use App\Models\User;
use App\Services\Auth0Management;
use App\Services\Auth0UserResolver;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

// Login e logout pelo Auth0 (a sessão depois do login é a sessão normal do Laravel)
class AuthController extends Controller
{
    private const LOGIN_FAILED = 'Não foi possível iniciar sessão com o Auth0. Tente novamente.';

    public function __construct(
        private Auth0UserResolver $resolver,
        private Auth0Management $management,
    ) {
    }

    // Vai direto para o Auth0; a página só aparece quando há um erro de login para mostrar
    // (assim a mensagem é vista e não há um ciclo Auth0 → recusa → Auth0 com a sessão do Auth0 ainda ativa)
    public function showLogin(Request $request)
    {
        if (!$request->session()->has('error')) {
            return redirect()->route('auth0.redirect');
        }

        return view('auth.login');
    }

    // Envia a pessoa para a página de login do Auth0
    public function redirectToAuth0()
    {
        return Socialite::driver('auth0')->scopes(['openid', 'profile', 'email'])->redirect();
    }

    // O Auth0 devolve a pessoa aqui depois do login
    public function handleCallback(Request $request): RedirectResponse
    {
        // Cancelado ou recusado no Auth0
        if ($request->has('error')) {
            Log::info('Login Auth0 cancelado ou recusado', ['error' => $request->query('error')]);

            return $this->backToLogin(self::LOGIN_FAILED);
        }

        try {
            $auth0User = Socialite::driver('auth0')->user();
            $user = $this->resolver->resolve($auth0User);
        } catch (Auth0LoginRefused $e) {
            return $this->backToLogin($e->getMessage());
        } catch (Throwable $e) {
            // state inválido (pedido adulterado ou repetido), código expirado, Auth0 indisponível...
            Log::warning('Falha no login pelo Auth0', ['exception' => $e::class, 'message' => $e->getMessage()]);

            return $this->backToLogin(self::LOGIN_FAILED);
        }

        return $this->completeLogin($request, $user);
    }

    // Termina a sessão na EquipShare e no Auth0 (senão o botão voltava a entrar sozinho)
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $request->session()->flash('success', 'Sessão terminada com sucesso.');

        $domain = config('services.auth0.domain');
        $clientId = config('services.auth0.client_id');

        if (!$domain || !$clientId) {
            return redirect()->route('home');
        }

        return redirect()->away("https://{$domain}/v2/logout?" . http_build_query([
            'client_id' => $clientId,
            // O endereço público do site (APP_URL), igual ao registado em "Allowed Logout URLs" no Auth0
            'returnTo' => rtrim((string) config('app.url'), '/'),
        ]));
    }

    private function completeLogin(Request $request, User $user): RedirectResponse
    {
        Auth::login($user);
        $request->session()->regenerate();

        // O site é a fonte dos perfis: corrige no Auth0 o que lá estiver diferente.
        // Se o Auth0 falhar, a pessoa entra na mesma (fica corrigido num próximo login).
        try {
            $this->management->syncRole($user);
        } catch (Auth0ManagementException $e) {
            Log::warning('Não foi possível copiar o perfil para o Auth0 no login', ['user_id' => $user->id, 'message' => $e->getMessage()]);
        }

        if ($user->isAdmin()) {
            return redirect()->intended(route('dashboard'));
        }

        return redirect()->intended(route('home'));
    }

    private function backToLogin(string $message): RedirectResponse
    {
        return redirect()->route('login')->with('error', $message);
    }
}
