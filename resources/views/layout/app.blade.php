<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="{{ asset('img/favicon.ico') }}" type="image/x-icon">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&display=swap" rel="stylesheet">

    <title>@yield('title', 'Ateliah - Dashboard')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js','resources/css/kanban.css'])
    @yield('css')
    @yield('styles')
</head>

<body class="bg-surface font-sans text-text">
    <div class="flex min-h-screen">
        <!-- Sidebar fixa — ver prototipo/conceito.md, seção "2. Sidebar (menu)" -->
        <aside class="hidden md:flex flex-col w-64 h-screen sticky top-0 bg-primary p-5 flex-shrink-0 overflow-y-auto">
            <img src="{{ asset('img/logo-ateliah-branco.png') }}?v={{ filemtime(public_path('img/logo-ateliah-branco.png')) }}"
                alt="Ateliah" class="w-full px-2 mb-8">

            <nav class="flex-1 space-y-1">
                <a href="{{ route('dashboard.index') }}"
                    class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl
           {{ request()->routeIs('dashboard.index') ? 'bg-white/15 text-white' : 'text-white/70 hover:bg-white/10' }}">
                    <i class="mr-3 fas fa-fw fa-house"></i>
                    Meu Ateliê
                </a>

                <a href="{{ route('trabalhos.index') }}"
                    class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl
           {{ request()->routeIs('trabalhos.*') ? 'bg-white/15 text-white' : 'text-white/70 hover:bg-white/10' }}">
                    <i class="mr-3 fas fa-fw fa-shirt"></i>
                    Trabalhos
                </a>

                <a href="{{ route('dashboard.clientes') }}"
                    class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl
           {{ request()->routeIs('dashboard.clientes') || request()->routeIs('clientes.*') ? 'bg-white/15 text-white' : 'text-white/70 hover:bg-white/10' }}">
                    <i class="mr-3 fas fa-fw fa-users"></i>
                    Clientes
                </a>

                <a href="{{ route('agenda.index') }}"
                    class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl
           {{ request()->routeIs('agenda.*') ? 'bg-white/15 text-white' : 'text-white/70 hover:bg-white/10' }}">
                    <i class="mr-3 fas fa-fw fa-calendar-days"></i>
                    Agenda
                </a>

                <a href="{{ route('recebimentos.index') }}"
                    class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl
           {{ request()->routeIs('recebimentos.*') ? 'bg-white/15 text-white' : 'text-white/70 hover:bg-white/10' }}">
                    <i class="mr-3 fas fa-fw fa-wallet"></i>
                    Recebimentos
                </a>

                <div class="my-3 border-t border-white/10"></div>

                @can('viewAny', \App\Models\User::class)
                    <a href="{{ route('funcionarios.index') }}"
                        class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl
           {{ request()->routeIs('funcionarios.*') ? 'bg-white/15 text-white' : 'text-white/70 hover:bg-white/10' }}">
                        <i class="mr-3 fas fa-fw fa-id-badge"></i>
                        Funcionários
                    </a>
                @endcan

                <a href="{{ route('dashboard.configuracoes') }}"
                    class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl
           {{ request()->routeIs('dashboard.configuracoes') ? 'bg-white/15 text-white' : 'text-white/70 hover:bg-white/10' }}">
                    <i class="mr-3 fas fa-fw fa-gear"></i>
                    Configurações
                </a>
            </nav>

            <div class="pt-4 mt-4 border-t border-white/10">
                <div class="flex items-center gap-3 px-2 mb-3">
                    <div class="relative inline-flex items-center justify-center w-9 h-9 overflow-hidden bg-white/15 rounded-full flex-shrink-0">
                        @if ($funcionario->photo)
                            <img class="h-9 w-9 rounded-full object-cover" src="{{ asset('storage/' . $funcionario->photo) }}" alt="{{ $funcionario->name }}" />
                        @else
                            <span class="text-sm font-medium text-white">{{ substr($funcionario->name ?? 'A', 0, 1) }}</span>
                        @endif
                    </div>
                    <p class="text-sm font-medium text-white truncate">{{ Auth::user()->name }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="flex items-center px-2 py-1.5 text-xs font-medium text-white/60 hover:text-white">
                        <i class="mr-2 fas fa-fw fa-arrow-right-from-bracket"></i>
                        Sair
                    </button>
                </form>
            </div>
        </aside>

        <!-- Área principal — sem barra superior tradicional; cada página começa com seu próprio título -->
        <main class="flex-1 overflow-y-auto p-6 md:p-8">
            <div class="max-w-[1500px] mx-auto">
                <header class="flex items-center justify-between gap-4 mb-8 flex-wrap">
                    <div>
                        <h2 class="text-3xl font-semibold tracking-tight text-ateliah-900">@yield('page-title', 'Meu Ateliê')</h2>
                        @hasSection('page-subtitle')
                            <p class="text-sm text-gray-500 mt-1">@yield('page-subtitle')</p>
                        @endif
                    </div>
                    <div class="flex items-center gap-2">
                        @if (request()->routeIs('dashboard.index'))
                            <button type="button" id="busca-abrir-btn" class="w-11 h-11 flex items-center justify-center rounded-xl border border-border text-gray-500 hover:bg-gray-50" title="Buscar">
                                <i class="fas fa-magnifying-glass"></i>
                            </button>
                            <button type="button" class="w-11 h-11 flex items-center justify-center rounded-xl border border-border text-gray-500 hover:bg-gray-50" title="Notificações">
                                <i class="fas fa-bell"></i>
                            </button>
                        @endif
                        @yield('page-actions')
                    </div>
                </header>

                @yield('content')
            </div>
        </main>
    </div>

    {{-- Modal: Busca global (Clientes + Trabalhos) --}}
    <div id="busca-modal" data-busca-url="{{ route('busca.index') }}" class="hidden fixed inset-0 z-50 flex items-start justify-center bg-black/40 p-4 pt-24">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-lg">
            <div class="px-5 py-4 border-b border-border flex items-center gap-3">
                <i class="fas fa-magnifying-glass text-gray-400"></i>
                <input type="text" id="busca-input" placeholder="Buscar cliente ou trabalho..."
                    class="flex-1 text-sm focus:outline-none" autocomplete="off">
                <button type="button" id="busca-fechar-btn" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-xmark"></i>
                </button>
            </div>
            <div id="busca-resultados" class="max-h-96 overflow-y-auto p-2">
                <p class="text-sm text-gray-400 text-center py-8">Digite pelo menos 2 letras para buscar.</p>
            </div>
        </div>
    </div>

    @yield('js') {{-- Se você precisar de JavaScript específico para alguma página --}}
</body>

</html>
