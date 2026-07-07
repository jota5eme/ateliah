<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ateliah - Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <div class="hidden md:flex md:flex-shrink-0">
            <div class="flex flex-col w-64 bg-gray-800">
                <div class="flex items-center justify-center h-16 px-4 bg-gray-900">
                    <h1 class="text-xl font-bold text-white">Ateliah</h1>
                </div>
                <div class="flex flex-col flex-1 overflow-y-auto">
                    <nav class="flex-1 px-2 py-4 space-y-1">
                        <a href="#" class="flex items-center px-2 py-2 text-sm font-medium text-white bg-gray-700 rounded-md">
                            <i class="mr-3 fas fa-tachometer-alt"></i>
                            Dashboard
                        </a>
                        <a href="#" class="flex items-center px-2 py-2 text-sm font-medium text-gray-300 rounded-md hover:bg-gray-700 hover:text-white">
                            <i class="mr-3 fas fa-users"></i>
                            Clientes
                        </a>
                        <a href="#" class="flex items-center px-2 py-2 text-sm font-medium text-gray-300 rounded-md hover:bg-gray-700 hover:text-white">
                            <i class="mr-3 fas fa-user-tie"></i>
                            Funcionários
                        </a>
                        <a href="#" class="flex items-center px-2 py-2 text-sm font-medium text-gray-300 rounded-md hover:bg-gray-700 hover:text-white">
                            <i class="mr-3 fas fa-clipboard-list"></i>
                            Ordens de Serviço
                        </a>
                        <a href="#" class="flex items-center px-2 py-2 text-sm font-medium text-gray-300 rounded-md hover:bg-gray-700 hover:text-white">
                            <i class="mr-3 fas fa-cog"></i>
                            Configurações
                        </a>
                    </nav>
                </div>
                <div class="flex items-center p-4 border-t border-gray-700">
                    <div class="flex items-center">
                        <!--<img class="w-8 h-8 rounded-full" src="/api/placeholder/40/40" alt="Avatar">-->
                        <div class="ml-3">
                            
                            
                            <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="px-4 py-2 text-sm text-white bg-indigo-400 rounded-md hover:bg-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                Sair
                            </button>
                        </form>
                        </div>
                    </div>
                    <!-- sair/logout -->
                    <form method="POST" action="{{ route('logout') }}">
                            @csrf
                    <button class="text-gray-400 hover:text-white">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
                </div>
            </div>
        </div>

        <!-- Main content -->
        <div class="flex flex-col flex-1 overflow-hidden">
            <!-- Top bar -->
            <header class="flex items-center justify-between h-16 px-6 bg-white border-b border-gray-200">
                <div class="flex items-center">
                    <button class="text-gray-500 md:hidden">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h2 class="ml-4 text-xl font-semibold text-gray-800">Dashboard</h2>
                </div>
                <div class="flex items-center">
                    <button class="p-1 mr-4 text-gray-500 rounded-full hover:bg-gray-100">
                        <i class="fas fa-bell"></i>
                    </button>
                    <div class="relative ml-1">
                        
                        <h1 class="text-2 font-semibold text-gray-500">Bem-vindo(a) {{ Auth::user()->name }}</h1>
                        
                        
                    </div>
                </div>
            </header>

            <!-- Main content area -->
            <main class="flex-1 overflow-y-auto p-6">
                <div class="grid grid-cols-1 gap-6 mb-6 lg:grid-cols-3">
                    <div class="p-4 bg-white rounded-lg shadow">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 p-3 mr-4 bg-indigo-100 rounded">
                                <i class="text-xl text-indigo-500 fas fa-tasks"></i>
                            </div>
                            <div>
                                <p class="mb-2 text-sm font-medium text-gray-600">Ordens em Aberto</p>
                                <p class="text-lg font-semibold text-gray-700">12</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-4 bg-white rounded-lg shadow">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 p-3 mr-4 bg-green-100 rounded">
                                <i class="text-xl text-green-500 fas fa-check-circle"></i>
                            </div>
                            <div>
                                <p class="mb-2 text-sm font-medium text-gray-600">Finalizadas Hoje</p>
                                <p class="text-lg font-semibold text-gray-700">5</p>
                            </div>
                        </div>
                    </div>
                    <div class="p-4 bg-white rounded-lg shadow">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 p-3 mr-4 bg-red-100 rounded">
                                <i class="text-xl text-red-500 fas fa-exclamation-triangle"></i>
                            </div>
                            <div>
                                <p class="mb-2 text-sm font-medium text-gray-600">Prazo Próximo</p>
                                <p class="text-lg font-semibold text-gray-700">3</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-800">Ordens Recentes</h3>
                        <a href="#" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">Ver todas</a>
                    </div>
                    <div class="overflow-hidden bg-white shadow sm:rounded-md">
                        <ul class="divide-y divide-gray-200">
                            <li>
                                <a href="#" class="block hover:bg-gray-50">
                                    <div class="flex items-center px-4 py-4 sm:px-6">
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium text-indigo-600 truncate">OS #1234 - Ajuste de Vestido</p>
                                            <p class="mt-1 text-sm text-gray-500">Cliente: Ana Paula</p>
                                            <p class="mt-1 text-sm text-gray-500">Prazo: 05/05/2025</p>
                                        </div>
                                        <div class="ml-4">
                                            <span class="px-2 py-1 text-xs font-medium text-green-800 bg-green-100 rounded-full">Em Andamento</span>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a href="#" class="block hover:bg-gray-50">
                                    <div class="flex items-center px-4 py-4 sm:px-6">
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium text-indigo-600 truncate">OS #1233 - Confecção de Calça</p>
                                            <p class="mt-1 text-sm text-gray-500">Cliente: Carlos Silva</p>
                                            <p class="mt-1 text-sm text-gray-500">Prazo: 07/05/2025</p>
                                        </div>
                                        <div class="ml-4">
                                            <span class="px-2 py-1 text-xs font-medium text-yellow-800 bg-yellow-100 rounded-full">Aguardando Material</span>
                                        </div>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a href="#" class="block hover:bg-gray-50">
                                    <div class="flex items-center px-4 py-4 sm:px-6">
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium text-indigo-600 truncate">OS #1232 - Barra de Vestido Longo</p>
                                            <p class="mt-1 text-sm text-gray-500">Cliente: Marina Costa</p>
                                            <p class="mt-1 text-sm text-gray-500">Prazo: 04/05/2025</p>
                                        </div>
                                        <div class="ml-4">
                                            <span class="px-2 py-1 text-xs font-medium text-red-800 bg-red-100 rounded-full">Urgente</span>
                                        </div>
                                    </div>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                    <div class="p-6 bg-white rounded-lg shadow">
                        <h3 class="mb-4 text-lg font-semibold text-gray-800">Clientes Recentes</h3>
                        <ul class="divide-y divide-gray-200">
                            <li class="py-3">
                                <div class="flex items-center">
                                    <img class="w-10 h-10 rounded-full" src="/api/placeholder/40/40" alt="Cliente">
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-gray-900">Maria Oliveira</p>
                                        <p class="text-xs text-gray-500">Cadastrado em 01/05/2025</p>
                                    </div>
                                </div>
                            </li>
                            <li class="py-3">
                                <div class="flex items-center">
                                    <img class="w-10 h-10 rounded-full" src="/api/placeholder/40/40" alt="Cliente">
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-gray-900">João Silva</p>
                                        <p class="text-xs text-gray-500">Cadastrado em 30/04/2025</p>
                                    </div>
                                </div>
                            </li>
                            <li class="py-3">
                                <div class="flex items-center">
                                    <img class="w-10 h-10 rounded-full" src="/api/placeholder/40/40" alt="Cliente">
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-gray-900">Ana Santos</p>
                                        <p class="text-xs text-gray-500">Cadastrado em 29/04/2025</p>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <div class="p-6 bg-white rounded-lg shadow">
                        <h3 class="mb-4 text-lg font-semibold text-gray-800">Serviços Populares</h3>
                        <div class="space-y-4">
                            <div class="flex items-center">
                                <div class="flex-1">
                                    <h4 class="text-sm font-medium text-gray-900">Ajuste de Vestido</h4>
                                    <div class="flex mt-1">
                                        <div class="flex-1 h-2 rounded-full bg-gray-200">
                                            <div class="w-3/4 h-2 bg-indigo-500 rounded-full"></div>
                                        </div>
                                        <span class="ml-2 text-xs font-medium text-gray-500">75%</span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <div class="flex-1">
                                    <h4 class="text-sm font-medium text-gray-900">Barra de Calça</h4>
                                    <div class="flex mt-1">
                                        <div class="flex-1 h-2 rounded-full bg-gray-200">
                                            <div class="w-2/3 h-2 bg-indigo-500 rounded-full"></div>
                                        </div>
                                        <span class="ml-2 text-xs font-medium text-gray-500">66%</span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <div class="flex-1">
                                    <h4 class="text-sm font-medium text-gray-900">Confecção de Camisa</h4>
                                    <div class="flex mt-1">
                                        <div class="flex-1 h-2 rounded-full bg-gray-200">
                                            <div class="w-1/2 h-2 bg-indigo-500 rounded-full"></div>
                                        </div>
                                        <span class="ml-2 text-xs font-medium text-gray-500">50%</span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <div class="flex-1">
                                    <h4 class="text-sm font-medium text-gray-900">Reparo de Zíper</h4>
                                    <div class="flex mt-1">
                                        <div class="flex-1 h-2 rounded-full bg-gray-200">
                                            <div class="w-2/5 h-2 bg-indigo-500 rounded-full"></div>
                                        </div>
                                        <span class="ml-2 text-xs font-medium text-gray-500">40%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>