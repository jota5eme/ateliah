@extends('layout.app')

@section('title', 'Excluir Cliente')
@section('page-title', 'Excluir Cliente')
@section('content')

    <div class="flex flex-1 overflow-hidden">
        <!-- Sidebar -->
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

        <!-- Main content -->
        <div class="w-full mx-auto">
            <!-- Card de confirmação de exclusão -->
            <div class="bg-white shadow overflow-hidden sm:rounded-md">
                <div class="p-6">
                    <!-- Header da página -->
                    <div class="mb-6 flex items-center justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">Confirmar Exclusão</h3>
                            <p class="mt-1 text-sm text-gray-600">
                                Você está prestes a excluir permanentemente o cliente abaixo. Esta ação não pode ser desfeita.
                            </p>
                        </div>
                    </div>

                    <!-- Dados do Cliente em estilo de tabela -->
                    <div class="bg-gray-50 rounded-lg overflow-hidden mb-6">
                        <div class="px-4 py-3 bg-gray-100 border-b border-gray-200">
                            <h4 class="text-sm font-medium text-gray-700 uppercase tracking-wider">
                                <i class="fas fa-user mr-2"></i>
                                Dados do Cliente
                            </h4>
                        </div>
                        
                        <div class="divide-y divide-gray-200">
                            <div class="px-6 py-4 flex justify-between">
                                <div class="flex items-center">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ $cliente->name }}</div>
                                        <div class="text-sm text-gray-500">Cliente desde: {{ $cliente->created_at->format('d/m/Y') }}</div>
                                    </div>
                                </div>
                                <div class="text-right">
                                    @if ($cliente->ativo)
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                            Ativo
                                        </span>
                                    @else
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                            Inativo
                                        </span>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="px-6 py-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm font-medium text-gray-500">CPF</p>
                                    <p class="mt-1 text-sm text-gray-900">{{ $cliente->cpf }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Telefone</p>
                                    <p class="mt-1 text-sm text-gray-900">{{ $cliente->telefone }}</p>
                                </div>
                            </div>
                            
                            <div class="px-6 py-4">
                                <p class="text-sm font-medium text-gray-500">E-mail</p>
                                <p class="mt-1 text-sm text-gray-900">{{ $cliente->email }}</p>
                            </div>
                            
                            <div class="px-6 py-4">
                                <p class="text-sm font-medium text-gray-500">Endereço Completo</p>
                                <p class="mt-1 text-sm text-gray-900">
                                    {{ $cliente->endereco }}, {{ $cliente->numero }}
                                    @if ($cliente->complemento)
                                        - {{ $cliente->complemento }}
                                    @endif
                                    <br>
                                    {{ $cliente->bairro }} - {{ $cliente->cidade }}/{{ $cliente->estado }}
                                    <br>
                                    CEP: {{ $cliente->cep }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Alerta de aviso -->
                    <div class="bg-red-50 border border-red-200 rounded-md p-4 mb-6">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-exclamation-triangle text-red-400"></i>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-red-800">
                                    Atenção! Esta ação é irreversível
                                </h3>
                                <div class="mt-2 text-sm text-red-700">
                                    <p>Ao confirmar a exclusão, todos os dados do cliente serão permanentemente removidos do sistema, incluindo:</p>
                                    <ul class="list-disc list-inside mt-1">
                                        <li>Informações pessoais e de contato</li>
                                        <li>Histórico de serviços realizados</li>
                                        <li>Dados de faturamento relacionados</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Formulário de Exclusão -->
                    <form id="deleteClientForm" method="POST" action="{{ route('clientes.destroy', $cliente->id) }}">
                        @csrf
                        @method('DELETE')

                        <!-- Botões de ação no mesmo estilo da página principal -->
                        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse rounded-md">
                            <button type="submit"
                                class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm">
                                <i class="fas fa-trash-alt mr-2"></i>
                                Confirmar Exclusão
                            </button>
                            <a href="{{ route('dashboard.clientes') }}"
                                class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm">
                                <i class="fas fa-arrow-left mr-2"></i>
                                Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const deleteForm = document.getElementById('deleteClientForm');

            if (deleteForm) {
                deleteForm.addEventListener('submit', function(e) {
                    if (!confirm(
                            'Tem certeza que deseja excluir este cliente permanentemente? Esta ação não pode ser desfeita.'
                            )) {
                        e.preventDefault();
                    }
                });
            }
        });
    </script>
@endsection