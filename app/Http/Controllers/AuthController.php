<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
}