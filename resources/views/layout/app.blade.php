<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="{{ asset('img/favicon.ico') }}" type="image/x-icon">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

    <title>@yield('title', 'Ateliah - Dashboard')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js','resources/css/kanban.css'])
    @yield('css')
    @yield('styles')
</head>

<body class="bg-gray-100">
    <div class="flex h-screen overflow-hidden">
        <div class="hidden md:flex md:flex-shrink-0">
            <div class="flex flex-col w-64 bg-gray-800">
                <div class="flex items-center justify-center h-16 px-4 bg-[#3B2B63]">
                    <h1 class="text-xl font-bold text-white">Ateliah</h1>
                </div>
                <div class="flex flex-col flex-1 overflow-y-auto "
                    style="background-image: url('{{ asset('img/dashboard.png') }}');">
                    <nav class="flex-1 px-2 py-4 space-y-1 bg-white/40 backdrop-blur-xs">
                        <a href="{{ route('dashboard.index') }}"
                            class="flex items-center px-2 py-2 text-sm font-medium rounded-md
           {{ request()->routeIs('dashboard.index') ? 'bg-[#6C4AB6] text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                            <i class="mr-3 fas fa-tachometer-alt"></i>
                            Dashboard
                        </a>

                        <a href="{{ route('dashboard.clientes') }}"
                            class="flex items-center px-2 py-2 text-sm font-medium rounded-md
           {{ request()->routeIs('dashboard.clientes') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                            <i class="mr-3 fas fa-users"></i>
                            Clientes
                        </a>

                        <a href="{{ route('funcionarios.index') }}"
                            class="flex items-center px-2 py-2 text-sm font-medium rounded-md
           {{ request()->routeIs('funcionarios.*') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                            <i class="mr-3 fas fa-user-tie"></i>
                            Funcionários
                        </a>

                        <a href="{{ route('ordens_servicos.index') }}"
                            class="flex items-center px-2 py-2 text-sm font-medium rounded-md
           {{ request()->routeIs('ordens_servicos.*') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                            <i class="mr-3 fas fa-clipboard-list"></i>
                            Ordens de Serviço
                        </a>

                        <a href="{{ route('dashboard.configuracoes') }}"
                            class="flex items-center px-2 py-2 text-sm font-medium rounded-md
           {{ request()->routeIs('dashboard.configuracoes') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                            <i class="mr-3 fas fa-cog"></i>
                            Configurações
                        </a>
                    </nav>

                </div>
                <div class="flex items-center justify-between p-4 border-t border-gray-700">
                    <div class="flex items-center">
                        <div class="flex items-center">
                            <div
                                class="relative inline-flex items-center justify-center w-10 h-10 overflow-hidden bg-gray-100 rounded-full dark:bg-gray-600">
                                @if ($funcionario->photo)
                                    <img class="h-10 w-10 rounded-full object-cover"
                                        src="{{ asset('storage/' . $funcionario->photo) }}"
                                        alt="{{ $funcionario->name }}" />
                                @else
                                    <span class="font-medium text-gray-600 dark:text-gray-300">
                                        {{ substr($funcionario->name ?? 'User', 0, 2) }}
                                    </span>
                                @endif
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-white">{{ Auth::user()->name }}</p>
                                <p class="text-xs font-medium text-gray-400">{{ $funcionario->cargo ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="text-gray-400 hover:text-white">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="flex flex-col flex-1 overflow-hidden  ">
            <header class="flex items-center justify-between h-16 px-6 bg-white border-b border-gray-200">
                <div class="flex items-center">
                    <button class="text-gray-500 md:hidden">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h2 class="ml-4 text-xl font-semibold text-gray-800">@yield('page-title', 'Dashboard')</h2>
                </div>
                <div class="flex items-center">
                    <button class="p-1 mr-4 text-gray-500 rounded-full hover:bg-gray-100">
                        <!-- <i class="fas fa-bell"></i>-->
                    </button>
                    <div class="relative ml-1">
                        <div
                            class="relative inline-flex items-center justify-center w-10 h-10 overflow-hidden bg-gray-100 rounded-full dark:bg-gray-600">
                            @if ($funcionario->photo)
                                <img class="h-10 w-10 rounded-full object-cover"
                                    src="{{ asset('storage/' . $funcionario->photo) }}"
                                    alt="{{ $funcionario->name }}" />
                            @else
                                <span class="font-medium text-gray-600 dark:text-gray-300">
                                    {{ substr($funcionario->name ?? 'User', 0, 2) }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-6 bg-white/38 backdrop-blur-md ">
                @yield('content')
            </main>
        </div>
    </div>
    @yield('js') {{-- Se você precisar de JavaScript específico para alguma página --}}
</body>

</html>
