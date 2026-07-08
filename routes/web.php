<?php

use App\Http\Controllers\AgendaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FuncionarioController;
use App\Http\Controllers\MedidaClienteController;
use App\Http\Controllers\PagamentoController;
use App\Http\Controllers\RecebimentoController;
use App\Http\Controllers\TipoServicoController;
use App\Http\Controllers\TrabalhoController;
use Illuminate\Support\Facades\Route;

// Rota da página inicial
Route::get('/', function () {
    return redirect()->route('login');
});

// Rotas de autenticação (acessíveis sem login)
Route::middleware('guest')->group(function () {
    Route::controller(AuthController::class)->group(function () {
        Route::get('/login', 'showLoginForm')->name('login');
        Route::post('/login', 'login')->middleware('throttle:5,1');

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
        Route::delete('/{cliente}', [ClientController::class, 'destroy'])->name('clientes.destroy');

        Route::put('/{cliente}/ativar', [ClientController::class, 'ativar'])->name('clientes.ativar');
        Route::put('/{cliente}/inativar', [ClientController::class, 'inativar'])->name('clientes.inativar');

        Route::post('/{cliente}/medidas', [MedidaClienteController::class, 'store'])->name('clientes.medidas.store');
        Route::delete('/{cliente}/medidas/{medida}', [MedidaClienteController::class, 'destroy'])->name('clientes.medidas.destroy');
    });

    // Rotas de páginas de Trabalhos
    Route::middleware('auth', 'can:viewAny,App\Models\Trabalho')->prefix('trabalhos')->group(function () {
        Route::get('/', [TrabalhoController::class, 'index'])->name('trabalhos.index');
        Route::get('/cadastrar_trabalho', [TrabalhoController::class, 'cadastrarTrabalho'])->name('trabalhos.cadastrar_trabalho');
        Route::post('/', [TrabalhoController::class, 'store'])->name('trabalhos.store');
        Route::get('/editar_trabalho/{trabalho}/', [TrabalhoController::class, 'editar'])->name('trabalhos.editar_trabalho');
        Route::put('/{trabalho}', [TrabalhoController::class, 'update'])->name('trabalhos.update');
        Route::delete('/excluir_trabalho/{trabalho}', [TrabalhoController::class, 'destroy'])->name('trabalhos.destroy');
        Route::get('/{trabalho}', [TrabalhoController::class, 'show'])->name('trabalhos.show');
        Route::patch('/{trabalho}', [TrabalhoController::class, 'updateTrabalhoStatus'])
            ->name('trabalhos.updateTrabalhoStatus');
        Route::patch('/{trabalho}/reabrir', [TrabalhoController::class, 'reabrir'])
            ->name('trabalhos.reabrir')
            ->middleware('can:reabrir,trabalho');

        Route::post('/{trabalho}/pagamentos', [PagamentoController::class, 'store'])->name('trabalhos.pagamentos.store');
        Route::delete('/{trabalho}/pagamentos/{pagamento}', [PagamentoController::class, 'destroy'])->name('trabalhos.pagamentos.destroy');

        Route::get('/{trabalho}/pdf', [TrabalhoController::class, 'gerarPdf'])->name('trabalhos.pdf');
    });

    Route::middleware('auth', 'can:viewAny,App\Models\Trabalho')->get('/agenda', [AgendaController::class, 'index'])->name('agenda.index');
    Route::middleware('auth', 'can:viewAny,App\Models\Trabalho')->get('/receber', [RecebimentoController::class, 'index'])->name('recebimentos.index');
});
