<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
   public function store(LoginRequest $request): RedirectResponse
    {
        // 1. Faz a autenticação padrão do Breeze (verifica email e senha)
        $request->authenticate();

        // 2. PEGA O USUÁRIO QUE ACABOU DE LOGAR
        $user = Auth::user();

        // 3. SE O USUÁRIO EXISTE E NÃO ESTÁ ATIVO (active = 0)
        if ($user && !$user->active) {
            // Desloga imediatamente
            Auth::logout();

            // Invalida a sessão para limpar vestígios
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            // Redireciona para o login com a mensagem de erro exata
            return redirect()->route('login')->with('error', 'Sua conta ainda não foi ativada pelo administrador.');
        }

        // 4. Se estiver ativo, regenera a sessão normalmente e segue para o dashboard
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
