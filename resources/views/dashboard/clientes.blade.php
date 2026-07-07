@extends('layout.app')

@section('title', 'Clientes')

@section('page-title', 'Clientes')

@section('content')

    <!-- Main content -->


    <!--sidebar secundaria -->
    <div class="flex flex-1 overflow-hidden">
        <div class="hidden md:flex md:flex-col w-64 border-r border-gray-200 bg-white rounded-lg shadow-lg">
            <div class="pt-6 pb-2 px-4">
                <h3 class="text-lg font-semibold text-gray-800">Funcionalidades</h3>
            </div>
            <div class="flex-1 px-4 py-2 overflow-y-auto">
                <nav class="space-y-1">
                    <a href="{{ route('dashboard.clientes') }}"
                        class="flex items-center px-2 py-2 text-sm font-medium rounded-md group
              {{ request()->routeIs('dashboard.clientes') ? 'bg-indigo-600 text-white' : 'text-gray-700 hover:bg-indigo-100 hover:text-indigo-600' }}">
                        <i class="mr-3 fas fa-tachometer-alt"></i>
                        <span>Clientes Cadastrados</span>
                    </a>

                    <a href="{{ route('clientes.cadastrar_clientes') }}"
                        class="flex items-center px-2 py-2 text-sm font-medium rounded-md group
              {{ request()->routeIs('clientes.cadastrar_clientes') ? 'bg-indigo-600 text-white' : 'text-gray-700 hover:bg-indigo-100 hover:text-indigo-600' }}">
                        <i class="mr-3 fas fa-users"></i>
                        <span>Novo Cliente</span>
                    </a>

                    
                </nav>

            </div>
        </div>

        <div class="w-full mx-auto">        

            <!-- Filtro e estatísticas -->
            <div class="bg-white p-4 rounded-lg shadow mb-6">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="p-3">
                        <p class="text-sm font-medium text-gray-500">Total de Clientes</p>
                        <p class="mt-1 text-3xl font-semibold text-gray-900">{{ $clientes->total() }}</p>
                    </div>
                    <div class="p-3">
                        <p class="text-sm font-medium text-gray-500">Clientes Ativos</p>
                        <p class="mt-1 text-3xl font-semibold text-gray-900">{{ $clientesAtivos }}</p>
                    </div>
                    <div class="p-3">
                        <p class="text-sm font-medium text-gray-500">Novos este Mês</p>
                        <p class="mt-1 text-3xl font-semibold text-gray-900">{{ $clientesNovosEsteMes }}</p>
                    </div>
                    <div class="p-3">
                        <p class="text-sm font-medium text-gray-500">Serviços em Andamento</p>
                        <p class="mt-1 text-3xl font-semibold text-gray-900">24</p>
                    </div>
                </div>
            </div>
            <div class="mb-6 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-800"></h3>
                <div class="flex space-x-3">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text"
                            class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                            placeholder="Buscar cliente...">
                    </div>
                    <!-- botão cadastrar novos clientes -->
                    <a href="{{ route('clientes.cadastrar_clientes') }}"
                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        <i class="fas fa-plus mr-2"></i>
                        Novo Cliente
                    </a>
                </div>
            </div>
            <!-- Lista de clientes -->
            <div class="bg-white shadow overflow-hidden sm:rounded-md">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Cliente
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Contato
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Serviços
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status
                            </th>
                            <th scope="col"
                                class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Ações
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($clientes as $cliente)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">

                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">{{ $cliente->name }}</div>
                                            <div class="text-sm text-gray-500">Cliente desde:
                                                {{ $cliente->created_at->format('d/m/Y') }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $cliente->telefone }}</div>
                                    <div class="text-sm text-gray-500">{{ $cliente->email }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">7 serviços realizados</div>
                                    <div class="text-sm text-gray-500">1 em andamento</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($cliente->ativo)
                                        <span
                                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                            Ativo
                                        </span>
                                    @else
                                        <span
                                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                            Inativo
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="{{ route('clientes.show', ['cliente' => $cliente->id]) }}"
                                        class="text-indigo-600 hover:text-indigo-900 mr-3" title="Ver detalhes">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('clientes.editar_clientes', ['cliente' => $cliente->id]) }}"
                                        class="text-blue-600 hover:text-blue-900 mr-3" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="{{ route('clientes.excluir_clientes', ['cliente' => $cliente->id]) }}">
                                    <button class="text-red-600 hover:text-red-900" title="Excluir">
                                        <i class="fas fa-trash-alt"></i>
                                    </a>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <!-- Paginação -->
                <div class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
                    <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                        <div>
                            <p class="text-sm text-gray-700">
                                Mostrando
                                <span class="font-medium">{{ $clientes->firstItem() }}</span>
                                a
                                <span class="font-medium">{{ $clientes->lastItem() }}</span>
                                de
                                <span class="font-medium">{{ $clientes->total() }}</span>
                                resultados
                            </p>
                        </div>
                        <div>
                            {{ $clientes->links() }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal para visualização do histórico de serviços (oculto por padrão) -->
            <div class="fixed inset-0 overflow-y-auto hidden" id="historico-modal">
                <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                    <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                        <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
                    </div>
                    <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                    <div
                        class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="sm:flex sm:items-start">
                                <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                    <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                        Histórico de Serviços - Ana Paula Santos
                                    </h3>
                                    <div class="mt-4">
                                        <div class="border-b border-gray-200 mb-4">
                                            <div class="py-3">
                                                <div class="flex justify-between items-center">
                                                    <div>
                                                        <p class="text-sm font-medium text-indigo-600">OS #1234 - Ajuste de
                                                            Vestido</p>
                                                        <p class="text-xs text-gray-500">Data: 01/05/2025</p>
                                                    </div>
                                                    <span
                                                        class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                        Concluído
                                                    </span>
                                                </div>
                                                <p class="mt-1 text-sm text-gray-600">Ajuste de vestido longo para festa.
                                                    Redução da barra e ajuste na cintura.</p>
                                                <p class="mt-1 text-sm text-gray-600">Valor: R$ 120,00</p>
                                            </div>
                                        </div>
                                        <div class="border-b border-gray-200 mb-4">
                                            <div class="py-3">
                                                <div class="flex justify-between items-center">
                                                    <div>
                                                        <p class="text-sm font-medium text-indigo-600">OS #1157 - Barra de
                                                            Calça</p>
                                                        <p class="text-xs text-gray-500">Data: 15/04/2025</p>
                                                    </div>
                                                    <span
                                                        class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                        Concluído
                                                    </span>
                                                </div>
                                                <p class="mt-1 text-sm text-gray-600">Ajuste de barra em calça jeans.</p>
                                                <p class="mt-1 text-sm text-gray-600">Valor: R$ 35,00</p>
                                            </div>
                                        </div>
                                        <div class="border-b border-gray-200 mb-4">
                                            <div class="py-3">
                                                <div class="flex justify-between items-center">
                                                    <div>
                                                        <p class="text-sm font-medium text-indigo-600">OS #1086 - Troca de
                                                            Zíper</p>
                                                        <p class="text-xs text-gray-500">Data: 03/04/2025</p>
                                                    </div>
                                                    <span
                                                        class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                        Concluído
                                                    </span>
                                                </div>
                                                <p class="mt-1 text-sm text-gray-600">Troca de zíper em vestido social.</p>
                                                <p class="mt-1 text-sm text-gray-600">Valor: R$ 45,00</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                            <button type="button"
                                class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                                Fechar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
@endsection
