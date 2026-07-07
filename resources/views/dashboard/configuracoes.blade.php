@extends('layout.app')

@section('title', 'Configurações - Ateliah')
@section('page-title', 'Configurações')

@section('content')

    @if (session()->has('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Sucesso!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Ops! Algo deu errado.</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white shadow-xl rounded-lg">
        <div class="px-6 py-4 bg-indigo-600 rounded-t-lg">
            <h3 class="text-xl font-semibold text-white"><i class="fas fa-tags mr-2"></i>Tipos de Serviço</h3>
        </div>

        <div class="p-6 space-y-6">
            <p class="text-sm text-gray-500">
                Tipos de serviço usados ao cadastrar itens numa Ordem de Serviço. Tipos inativos deixam de aparecer
                nos formulários de nova OS, mas continuam visíveis em OS antigas que já os usam.
            </p>

            <!-- Cadastrar novo tipo -->
            <form method="POST" action="{{ route('dashboard.configuracoes.tipos_servico.store') }}"
                class="flex items-end gap-3">
                @csrf
                <div class="flex-1">
                    <label for="nome" class="block text-sm font-medium text-gray-700">Novo tipo de serviço</label>
                    <input type="text" name="nome" id="nome" required placeholder="Ex: Bordado"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm p-2.5">
                </div>
                <button type="submit"
                    class="px-4 py-2.5 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-md shadow-sm hover:bg-indigo-700">
                    <i class="fas fa-plus mr-2"></i>Adicionar
                </button>
            </form>

            <!-- Lista de tipos -->
            <div class="bg-white shadow overflow-hidden sm:rounded-md border border-gray-200">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Nome</th>
                            <th scope="col"
                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status</th>
                            <th scope="col"
                                class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Ações</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($tiposServico as $tipo)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <form method="POST"
                                        action="{{ route('dashboard.configuracoes.tipos_servico.update', $tipo->id) }}"
                                        class="flex items-center gap-2">
                                        @csrf
                                        @method('PUT')
                                        <input type="text" name="nome" value="{{ $tipo->nome }}" required
                                            class="border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm p-1.5">
                                        <button type="submit" class="text-indigo-600 hover:text-indigo-900 text-sm"
                                            title="Salvar nome">
                                            <i class="fas fa-save"></i>
                                        </button>
                                    </form>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($tipo->ativo)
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
                                    @if ($tipo->ativo)
                                        <form method="POST"
                                            action="{{ route('dashboard.configuracoes.tipos_servico.inativar', $tipo->id) }}">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="text-gray-500 hover:text-gray-700"
                                                title="Inativar">
                                                <i class="fas fa-toggle-on"></i> Inativar
                                            </button>
                                        </form>
                                    @else
                                        <form method="POST"
                                            action="{{ route('dashboard.configuracoes.tipos_servico.ativar', $tipo->id) }}">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="text-green-600 hover:text-green-800"
                                                title="Ativar">
                                                <i class="fas fa-toggle-off"></i> Ativar
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-center text-gray-500">Nenhum tipo de serviço
                                    cadastrado.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
