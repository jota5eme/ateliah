<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        // Permissões de Client, User (funcionários) e Trabalho vivem em app/Policies
        // (ClientPolicy, UserPolicy, TrabalhoPolicy), auto-descobertas pelo Laravel.
        // "gerenciar-dashboard" não mapeia pra um Model específico, então continua Gate.

        if ($this->app->environment('production')) {
        URL::forceScheme('https');
   }
        Gate::define('gerenciar-dashboard', function ($user) {
            return $user && in_array($user->nivel_acesso, ['administrador', 'gerente']);
        });

        View::composer('layout.app', function ($view) {
            $view->with('funcionario', Auth::user());
        });
    }
}
