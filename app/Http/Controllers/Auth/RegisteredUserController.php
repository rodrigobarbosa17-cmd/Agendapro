<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Valida os campos enviados pelo formulário
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // 2. Cria o usuário no banco de dados já definindo 'active' como 0 (inativo)
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'active' => 0, 
        ]);

        // 3. Dispara o evento de registro do Laravel
        event(new Registered($user));

        // 4. Verifica se o usuário NÃO está ativo
        if (!$user->active) {
            // Garante que nenhuma sessão de login fique ativa
            Auth::logout();

            // Redireciona para a tela de login com a mensagem de erro
            return redirect()->route('login')->with('error', 'Sua conta ainda não foi ativada pelo administrador.');
        }

        // 5. Se por acaso estiver ativo, loga normalmente
        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}