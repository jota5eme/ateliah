<?php

use App\Http\Controllers\AgendaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BuscaController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ConfiguracaoAtelieController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FuncionarioController;
use App\Http\Controllers\MedidaClienteController;
use App\Http\Controllers\PagamentoController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\RecebimentoController;
use App\Http\Controllers\TipoPecaController;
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
        Route::post('/esqueci-senha', 'sendResetLink')->middleware('throttle:5,1')->name('password.email');
        Route::get('/redefinir-senha/{token}', 'showResetForm')->name('password.reset');
        Route::post('/redefinir-senha', 'resetPassword')->middleware('throttle:5,1')->name('password.update');
    });
});

// Rotas protegidas (requerem autenticação)
Route::middleware('auth')->group(function () {
    // Logout (apenas para autenticados)
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Busca global do header (Clientes + Trabalhos)
    Route::get('/buscar', [BuscaController::class, 'index'])->name('busca.index');

    // Meu perfil (nome, e-mail, senha) — qualquer usuário logado, sem gate extra:
    // é sempre "o próprio usuário", nunca um id de rota.
    Route::put('/perfil', [PerfilController::class, 'update'])->name('perfil.update');

    // Rotas do dashboard com prefixo

    // Configurações fica fora do gate: a seção "Meu perfil" é de qualquer
    // usuário logado. Só a seção "Tipos de Serviço" (dentro da view, via
    // @can) e as rotas de CRUD abaixo continuam restritas a admin/gerente.
    Route::middleware('auth')->prefix('dashboard')->name('dashboard.')->group(function () {
        Route::get('/configuracoes', [DashboardController::class, 'exibirConfiguracoes'])->name('configuracoes');
    });

    Route::middleware(['auth', 'can:gerenciar-dashboard'])->prefix('dashboard')->name('dashboard.')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('index');
        Route::get('/clientes', [DashboardController::class, 'exibirClientes'])->name('clientes');

        Route::prefix('configuracoes/tipos-servico')->name('configuracoes.tipos_servico.')->group(function () {
            Route::post('/', [TipoServicoController::class, 'store'])->name('store');
            Route::put('/{tipoServico}', [TipoServicoController::class, 'update'])->name('update');
            Route::put('/{tipoServico}/ativar', [TipoServicoController::class, 'ativar'])->name('ativar');
            Route::put('/{tipoServico}/inativar', [TipoServicoController::class, 'inativar'])->name('inativar');
        });

        Route::prefix('configuracoes/tipos-peca')->name('configuracoes.tipos_peca.')->group(function () {
            Route::post('/', [TipoPecaController::class, 'store'])->name('store');
            Route::put('/{tipoPeca}', [TipoPecaController::class, 'update'])->name('update');
            Route::put('/{tipoPeca}/ativar', [TipoPecaController::class, 'ativar'])->name('ativar');
            Route::put('/{tipoPeca}/inativar', [TipoPecaController::class, 'inativar'])->name('inativar');
        });

        Route::put('/configuracoes/atelie', [ConfiguracaoAtelieController::class, 'update'])->name('configuracoes.atelie.update');
    });

    // Rotas de funcionários com proteção adicional
    Route::middleware(['auth', 'can:viewAny,App\Models\User'])->prefix('funcionarios')->group(function () {
        Route::get('/', [FuncionarioController::class, 'exibirFuncionarios'])->name('funcionarios.index');
        Route::get('/cadastrar', [FuncionarioController::class, 'exibirCadastrarFuncionarios'])->name('funcionarios.cadastrar_funcionarios');
        Route::get('/{funcionario}/editar_funcionarios', [FuncionarioController::class, 'edit'])->name('funcionarios.editar_funcionarios');
        Route::put('/{funcionario}', [FuncionarioController::class, 'update'])->name('funcionarios.update');
        Route::post('/', [FuncionarioController::class, 'store'])->name('funcionarios.store');
        Route::get('/{funcionario}', [FuncionarioController::class, 'show'])->name('funcionarios.show');
        Route::delete('/{funcionario}', [FuncionarioController::class, 'destroy'])->name('funcionarios.destroy');
    });

    Route::middleware(['auth', 'can:viewAny,App\Models\Client'])->prefix('clientes')->group(function () {

        Route::get('/cadastrar_clientes', [ClientController::class, 'exibirCadastrarClientes'])->name('clientes.cadastrar_clientes');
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
    Route::middleware(['auth', 'can:viewAny,App\Models\Trabalho'])->prefix('trabalhos')->group(function () {
        Route::get('/', [TrabalhoController::class, 'index'])->name('trabalhos.index');
        Route::get('/cadastrar_trabalho', [TrabalhoController::class, 'cadastrarTrabalho'])->name('trabalhos.cadastrar_trabalho');
        Route::post('/', [TrabalhoController::class, 'store'])->name('trabalhos.store');
        Route::get('/editar_trabalho/{trabalho}', [TrabalhoController::class, 'editar'])->name('trabalhos.editar_trabalho');
        Route::put('/{trabalho}', [TrabalhoController::class, 'update'])->name('trabalhos.update');
        Route::delete('/{trabalho}', [TrabalhoController::class, 'destroy'])->name('trabalhos.destroy');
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

    Route::middleware(['auth', 'can:viewAny,App\Models\Trabalho'])->get('/agenda', [AgendaController::class, 'index'])->name('agenda.index');
    Route::middleware(['auth', 'can:viewAny,App\Models\Trabalho'])->get('/receber', [RecebimentoController::class, 'index'])->name('recebimentos.index');
});
// Rota temporária de SETUP (Migrate + Seed)
Route::get('/setup-banco', function() {
    $log = [];
    try {
        $log[] = "▶ 1. Iniciando Migrations...";
        Artisan::call('migrate', ['--force' => true]);
        $log[] = Artisan::output();

        $log[] = "▶ 2. Iniciando Seeders...";
        Artisan::call('db:seed', ['--force' => true]);
        $log[] = Artisan::output();

        $log[] = "▶ 3. Verificação Final:";
        $totalUsers = \App\Models\User::count();
        $log[] = "Total de usuários no banco: " . $totalUsers;

        return "<pre style='background:#f4f4f4; padding:15px; border-radius:5px;'>" . implode("\n", $log) . "</pre>";

    } catch (\Exception $e) {
        return "<pre style='background:#ffebee; color:#c62828; padding:15px; border-radius:5px;'>❌ ERRO FATAL: " . $e->getMessage() . "</pre>";
    }
});// Rota inteligente de SETUP (só popula se o banco estiver vazio)
Route::get('/setup-banco', function() {
    $log = [];
    try {
        $log[] = "▶ 1. Verificando e aplicando Migrations pendentes...";
        Artisan::call('migrate', ['--force' => true]);
        $log[] = Artisan::output() ?: "Nenhuma migration pendente.";

        $log[] = "▶ 2. Verificando se já existe usuário no banco...";
        $totalUsers = \App\Models\User::count();
        $adminExists = \App\Models\User::where('usuario', 'admin')->exists();

        if ($totalUsers === 0 || !$adminExists) {
            $log[] = "✅ Banco vazio ou sem admin. Iniciando Seeders com segurança...";

            Artisan::call('db:seed', ['--class' => 'AdminUserSeeder', '--force' => true]);
            $log[] = Artisan::output();

            Artisan::call('db:seed', ['--class' => 'DevDataSeeder', '--force' => true]);
            $log[] = Artisan::output();
        } else {
            $log[] = "⚠️ Banco já possui dados (Total de usuários: {$totalUsers}). Seeders ignorados para evitar duplicidade.";
        }

        $log[] = "▶ 3. Estado Final do Banco:";
        $log[] = "Total de usuários cadastrados: " . \App\Models\User::count();
        $log[] = "Agora você pode tentar logar com: admin / senha123";

        return "<pre style='background:#f4f4f4; padding:15px; border-radius:5px; font-family: monospace; line-height: 1.5;'>" . implode("\n", $log) . "</pre>";

    } catch (\Exception $e) {
        return "<pre style='background:#ffebee; color:#c62828; padding:15px; border-radius:5px; font-family: monospace;'>❌ ERRO FATAL: " . $e->getMessage() . "</pre>";
    }
});
Route::get('/rodar-meus-fakes', function() {
    try {
        Artisan::call('db:seed', ['--class' => 'DevDataSeeder', '--force' => true]);
        return "<pre style='background:#d4edda; color:#155724; padding:15px; border-radius:5px;'>✅ SEUS DADOS FAKES FORAM INSERIDOS COM SUCESSO!\n\n" . Artisan::output() . "</pre>";
    } catch (\Exception $e) {
        return "<pre style='background:#f8d7da; color:#721c24; padding:15px; border-radius:5px;'>❌ ERRO: " . $e->getMessage() . "</pre>";
    }
});
// Rota temporária para criar o link de storage (APAGAR DEPOIS!)
Route::get('/criar-storage-link', function() {
    try {
        // Remove link antigo se existir para evitar erro
        if (file_exists(public_path('storage'))) {
            unlink(public_path('storage'));
        }

        // Cria o link correto
        Artisan::call('storage:link');

        return "<pre style='background:#d4edda; color:#155724; padding:15px; border-radius:5px; font-family: monospace;'>✅ Link de storage criado com sucesso!\n\n" . Artisan::output() . "</pre>";
    } catch (\Exception $e) {
        return "<pre style='background:#f8d7da; color:#721c24; padding:15px; border-radius:5px; font-family: monospace;'>❌ ERRO: " . $e->getMessage() . "</pre>";
    }
});
