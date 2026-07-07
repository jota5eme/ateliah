<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;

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
        Gate::define('gerenciar-funcionarios', function ($user) {
            // Verifica se o usuário está logado e tem nivel de acesso adequado
            return $user && in_array($user->nivel_acesso, ['administrador', 'gerente']);
        });

        // Adicione outras permissões se necessário
        Gate::define('gerenciar-clientes', function ($user) {
            return $user && in_array($user->nivel_acesso, ['administrador', 'gerente', 'funcionario']);
        });

        Gate::define('gerenciar-dashboard', function ($user) {
            return $user && in_array($user->nivel_acesso, ['administrador', 'gerente']);
        });
        Gate::define('gerenciar-ordens', function ($user) {
            return $user && in_array($user->nivel_acesso, ['administrador', 'gerente', 'funcionario']);
        });
        Gate::define('gerenciar-ordens_servicos', function ($user) {
            return $user && in_array($user->nivel_acesso, ['administrador', 'gerente', 'funcionario']);
        });
        
    View::composer('layout.app', function ($view) {
        $view->with('funcionario', Auth::user());
    });
    }
    
}
