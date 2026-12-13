<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Forçar HTTPS em produção para evitar avisos de segurança no navegador
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        // Permissões de Client, User (funcionários) e Trabalho vivem em app/Policies
        // (ClientPolicy, UserPolicy, TrabalhoPolicy), auto-descobertas pelo Laravel.
        // "gerenciar-dashboard" não mapeia pra um Model específico, então continua Gate.

        Gate::define('gerenciar-dashboard', function ($user) {
            return $user && in_array($user->nivel_acesso, ['administrador', 'gerente']);
        });

        View::composer('layout.app', function ($view) {
            $view->with('funcionario', Auth::user());
        });
    }
}
