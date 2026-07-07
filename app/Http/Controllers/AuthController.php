<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /**
     * Exibir o formulário de login
     */
    public function showLoginForm()
    {
        return view('login');
    }

    /**
     * Processar a tentativa de login
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'usuario' => 'required|string',
            'password' => 'required|string',
        ]);

        // Autenticação com 'name' ao invés de 'email'
        if (Auth::attempt(['usuario' => $credentials['usuario'], 'password' => $credentials['password']])) {
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard.index'));
        }

        return back()
            ->withErrors([
                'usuario' => 'As credenciais informadas não correspondem aos nossos registros.',
            ])
            ->onlyInput('usuario');
    }

    /**
     * Processar o logout do usuário
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    /**
     * Exibir o formulário de "esqueci minha senha"
     */
    public function showForgotPasswordForm()
    {
        return view('auth.esqueci_senha');
    }

    /**
     * Enviar o link de redefinição de senha por e-mail
     */
    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        Password::sendResetLink($request->only('email'));

        // Mensagem genérica sempre igual, não revela se o e-mail existe ou não.
        return back()->with('success', 'Se o e-mail informado estiver cadastrado, um link de redefinição de senha foi enviado.');
    }

    /**
     * Exibir o formulário de redefinição de senha
     */
    public function showResetForm(Request $request, string $token)
    {
        return view('auth.redefinir_senha', [
            'token' => $token,
            'email' => $request->email,
        ]);
    }

    /**
     * Processar a redefinição de senha
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->setRememberToken(Str::random(60));

                $user->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('success', 'Senha redefinida com sucesso! Faça login com a nova senha.')
            : back()->withErrors(['email' => __($status)]);
    }
}
