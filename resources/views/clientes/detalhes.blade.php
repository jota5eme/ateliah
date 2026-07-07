@extends('layout.app')

@section('title', $cliente->name . ' - Ateliah')
@section('page-title', 'Clientes')

@php
    $statusLabels = [
        'aberta' => 'Aberta',
        'em_andamento' => 'Em Andamento',
        'aguardando_material' => 'Aguardando Material',
        'aguardando_aprovacao' => 'Aguardando Aprovação',
        'pronta_retirada' => 'Pronta para Retirada',
        'finalizada' => 'Finalizada',
        'cancelada' => 'Cancelada',
    ];
@endphp

@section('content')

    @if (session()->has('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Sucesso!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-white shadow-xl rounded-lg">
        <div class="px-6 py-4 bg-indigo-600 rounded-t-lg flex justify-between items-center">
            <h3 class="text-xl font-semibold text-white">
                <i class="fas fa-user mr-2"></i>{{ $cliente->name }}
            </h3>
            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-white {{ $cliente->ativo ? 'text-green-700' : 'text-gray-700' }}">
                {{ $cliente->ativo ? 'Ativo' : 'Inativo' }}
            </span>
        </div>

        <div class="p-6 space-y-8">
            <!-- Dados do Cliente -->
            <fieldset class="border border-gray-300 p-4 rounded-md shadow-sm">
                <legend class="text-lg font-semibold text-indigo-700 px-2"><i class="fas fa-address-card mr-2"></i>Dados
                    do Cliente</legend>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-4 text-sm">
                    <div>
                        <p class="text-gray-500">CPF</p>
                        <p class="font-medium text-gray-800">{{ $cliente->cpf ?? '---' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Telefone</p>
                        <p class="font-medium text-gray-800">{{ $cliente->telefone ?? '---' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Email</p>
                        <p class="font-medium text-gray-800">{{ $cliente->email ?? '---' }}</p>
                    </div>
                    <div class="md:col-span-3">
                        <p class="text-gray-500">Endereço</p>
                        <p class="font-medium text-gray-800">
                            {{ $cliente->endereco ?? '---' }}
                            @if ($cliente->cidade || $cliente->estado)
                                — {{ $cliente->cidade }}{{ $cliente->cidade && $cliente->estado ? '/' : '' }}{{ $cliente->estado }}
                            @endif
                        </p>
                    </div>
                    @if ($cliente->observacoes)
                        <div class="md:col-span-3">
                            <p class="text-gray-500">Observações</p>
                            <p class="font-medium text-gray-800 whitespace-pre-line">{{ $cliente->observacoes }}</p>
                        </div>
                    @endif
                </div>
            </fieldset>

            <!-- Histórico de Ordens de Serviço -->
            <fieldset class="border border-gray-300 p-4 rounded-md shadow-sm">
                <legend class="text-lg font-semibold text-indigo-700 px-2"><i class="fas fa-clipboard-list mr-2"></i>Histórico
                    de Ordens de Serviço</legend>
                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="text-left text-gray-500 border-b border-gray-200">
                                <th class="py-2 pr-4">Número</th>
                                <th class="py-2 pr-4">Status</th>
                                <th class="py-2 pr-4">Data de Abertura</th>
                                <th class="py-2 pr-4 text-right">Valor Total</th>
                                <th class="py-2"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($cliente->ordens as $ordem)
                                <tr class="border-b border-gray-100">
                                    <td class="py-2 pr-4 font-medium">{{ $ordem->numero_os }}</td>
                                    <td class="py-2 pr-4">{{ $statusLabels[$ordem->status] ?? $ordem->status }}</td>
                                    <td class="py-2 pr-4">{{ \Carbon\Carbon::parse($ordem->data_abertura)->format('d/m/Y') }}</td>
                                    <td class="py-2 pr-4 text-right">R$ {{ number_format($ordem->valor_total, 2, ',', '.') }}</td>
                                    <td class="py-2 text-right">
                                        <a href="{{ route('ordens_servicos.show', $ordem->id) }}"
                                            class="text-indigo-600 hover:text-indigo-900" title="Ver Detalhes">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-4 text-center text-gray-500">Nenhuma Ordem de Serviço registrada para este cliente.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </fieldset>

            <!-- Ações -->
            <div class="flex items-center justify-end space-x-4 border-t border-gray-200 pt-6">
                <a href="{{ route('dashboard.clientes') }}"
                    class="px-6 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50">
                    Voltar
                </a>
                <a href="{{ route('clientes.editar_clientes', $cliente->id) }}"
                    class="px-6 py-2.5 text-sm font-medium text-white bg-indigo-600 border border-transparent rounded-md shadow-sm hover:bg-indigo-700">
                    <i class="fas fa-edit mr-2"></i>Editar
                </a>
            </div>
        </div>
    </div>

@endsection
