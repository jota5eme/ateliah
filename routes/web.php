<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FuncionarioController;
use App\Http\Controllers\OrdemController;
use App\Http\Controllers\PagamentoController;
use App\Http\Controllers\TipoServicoController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Rota da página inicial
Route::get('/', function () {
    return redirect()->route('login');
});

// Rotas de autenticação (acessíveis sem login)
Route::middleware('guest')->group(function () {
    Route::controller(AuthController::class)->group(function () {
        Route::get('/login', 'showLoginForm')->name('login');
        Route::post('/login', 'login');

        Route::get('/esqueci-senha', 'showForgotPasswordForm')->name('password.request');
        Route::post('/esqueci-senha', 'sendResetLink')->name('password.email');
        Route::get('/redefinir-senha/{token}', 'showResetForm')->name('password.reset');
        Route::post('/redefinir-senha', 'resetPassword')->name('password.update');
    });
});

// Rotas protegidas (requerem autenticação)
Route::middleware('auth')->group(function () {
    // Logout (apenas para autenticados)
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Rotas do dashboard com prefixo

    Route::middleware(['auth', 'can:gerenciar-dashboard'])->prefix('dashboard')->name('dashboard.')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('index');
        Route::get('/clientes', [DashboardController::class, 'exibirClientes'])->name('clientes');
        Route::get('/configuracoes', [DashboardController::class, 'exibirConfiguracoes'])->name('configuracoes');

        Route::prefix('configuracoes/tipos-servico')->name('configuracoes.tipos_servico.')->group(function () {
            Route::post('/', [TipoServicoController::class, 'store'])->name('store');
            Route::put('/{tipoServico}', [TipoServicoController::class, 'update'])->name('update');
            Route::put('/{tipoServico}/ativar', [TipoServicoController::class, 'ativar'])->name('ativar');
            Route::put('/{tipoServico}/inativar', [TipoServicoController::class, 'inativar'])->name('inativar');
        });
    });

    // Rotas de funcionários com proteção adicional
    Route::middleware('auth', 'can:viewAny,App\Models\User')->prefix('funcionarios')->group(function () {
        Route::get('/', [FuncionarioController::class, 'exibirFuncionarios'])->name('funcionarios.index');
        Route::get('/cadastrar', [FuncionarioController::class, 'FuncionariosExibirCadastrar'])->name('funcionarios.cadastrar_funcionarios');
        Route::get('/{funcionario}/editar_funcionarios', [FuncionarioController::class, 'edit'])->name('funcionarios.editar_funcionarios');
        Route::put('/{funcionario}', [FuncionarioController::class, 'update'])->name('funcionarios.update');
        // Route::delete('/excluir_funcionarios', [FuncionarioController::class, 'destroy'])->name('funcionarios.destroy');
        Route::post('/', [FuncionarioController::class, 'store'])->name('funcionarios.store');
        Route::get('/{funcionario}', [FuncionarioController::class, 'show'])->name('funcionarios.show');
        Route::delete('/excluir_funcionario/{funcionario}', [FuncionarioController::class, 'destroy'])->name('funcionarios.destroy');
    });

    Route::middleware('auth', 'can:viewAny,App\Models\Client')->prefix('clientes')->group(function () {

        Route::get('/cadastrar_clientes', [ClientController::class, 'ExibirCadastrarClientes'])->name('clientes.cadastrar_clientes');
        Route::post('/', [ClientController::class, 'store'])->name('clientes.store');
        Route::get('/{cliente}', [ClientController::class, 'show'])->name('clientes.show');
        Route::get('/{cliente}/editar_clientes', [ClientController::class, 'edit'])->name('clientes.editar_clientes');
        Route::put('/{cliente}', [ClientController::class, 'update'])->name('clientes.update');
        // routes/web.php
        Route::get('/{cliente}/excluir_clientes', [ClientController::class, 'excluirCliente'])->name('clientes.excluir_clientes');
        Route::delete('/{cliente}', [ClientController::class, 'destroy'])->name('clientes.destroy');

        Route::put('/{cliente}/ativar', [ClientController::class, 'ativar'])->name('clientes.ativar');
        Route::put('/{cliente}/inativar', [ClientController::class, 'inativar'])->name('clientes.inativar');
    });

    // Rotas de páginas de Ordens de Serviço
    Route::middleware('auth', 'can:viewAny,App\Models\Ordem')->prefix('ordens_servicos')->group(function () {
        Route::get('/', [OrdemController::class, 'index'])->name('ordens_servicos.index');
        Route::get('/cadastrar_ordem', [OrdemController::class, 'cadastrarOrdem'])->name('ordens_servicos.cadastrar_ordem');
        Route::post('/', [OrdemController::class, 'store'])->name('ordens_servicos.store');
        Route::get('/editar_ordem/{ordem}/', [OrdemController::class, 'editar'])->name('ordens_servicos.editar_ordem');
        Route::put('/{ordem}', [OrdemController::class, 'update'])->name('ordens_servicos.update');
        Route::delete('/excluir_ordem/{ordem}', [OrdemController::class, 'destroy'])->name('ordens_servicos.destroy');
        Route::get('/{ordem}', [OrdemController::class, 'show'])->name('ordens_servicos.show');
        Route::patch('/{ordem}', [OrdemController::class, 'updateOrdemStatus'])
            ->name('ordens_servicos.updateOrdemStatus');

        Route::post('/{ordem}/pagamentos', [PagamentoController::class, 'store'])->name('ordens_servicos.pagamentos.store');
        Route::delete('/{ordem}/pagamentos/{pagamento}', [PagamentoController::class, 'destroy'])->name('ordens_servicos.pagamentos.destroy');

        Route::get('/{ordem}/pdf', [OrdemController::class, 'gerarPdf'])->name('ordens_servicos.pdf');
    });

    Route::get('/debug-user', function () {
        $user = Auth::user();

        return $user ? $user->nivel_acesso : 'Não logado';
    })->middleware('auth');
});
