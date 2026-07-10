@extends('layout.app')

@section('title', 'Clientes - Ateliah')
@section('page-title', 'Clientes')
@section('page-subtitle', $clientes->total() . ' cliente(s) cadastrado(s)')

@section('page-actions')
    <a href="{{ route('clientes.cadastrar_clientes') }}"
        class="inline-flex items-center gap-2 h-11 px-5 rounded-xl bg-primary text-white text-sm font-medium shadow-sm hover:bg-primary-dark transition">
        <i class="fas fa-plus"></i> Novo Cliente
    </a>
@endsection

@section('content')
    <div class="space-y-6">
        <form action="{{ route('dashboard.clientes') }}" method="GET" class="relative max-w-sm">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fas fa-magnifying-glass text-gray-400 text-sm"></i>
            </div>
            <input type="text" name="search" value="{{ request('search') }}"
                class="block w-full h-11 pl-10 pr-3 border border-border rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-ateliah-500"
                placeholder="Buscar cliente...">
        </form>

        @if ($clientes->isEmpty())
            <div class="bg-white border border-border rounded-2xl p-12 text-center">
                <i class="fas fa-users text-3xl text-gray-300"></i>
                <p class="mt-3 text-sm text-gray-500">
                    @if (request('search'))
                        Nenhum cliente encontrado pra "{{ request('search') }}".
                    @else
                        Nenhum cliente cadastrado ainda.
                    @endif
                </p>
                <a href="{{ route('clientes.cadastrar_clientes') }}" class="inline-flex items-center gap-2 mt-4 text-sm font-medium text-primary hover:text-primary-dark">
                    <i class="fas fa-plus"></i> Cadastrar o primeiro cliente
                </a>
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($clientes as $cliente)
                <div class="bg-white border border-border rounded-xl p-4 hover:shadow-soft transition">
                    <div class="flex items-start gap-3">
                        <div class="w-12 h-12 rounded-full bg-ateliah-100 text-primary flex items-center justify-center text-lg font-semibold flex-shrink-0">
                            {{ strtoupper(substr($cliente->name, 0, 1)) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2">
                                <p class="font-medium text-ateliah-900 truncate">{{ $cliente->name }}</p>
                                @if ($cliente->ativo)
                                    <span class="w-2 h-2 rounded-full bg-success flex-shrink-0" title="Ativo"></span>
                                @else
                                    <span class="w-2 h-2 rounded-full bg-gray-300 flex-shrink-0" title="Inativo"></span>
                                @endif
                            </div>
                            <p class="text-xs text-gray-500 truncate">{{ $cliente->telefone ?? '---' }}</p>
                            <p class="text-xs text-gray-500 truncate">{{ $cliente->email ?? '---' }}</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between mt-3 pt-3 border-t border-border">
                        <p class="text-xs text-gray-500">
                            {{ $cliente->trabalhos_count }} trabalho(s)
                            @if ($cliente->trabalhos_em_producao_count > 0)
                                · {{ $cliente->trabalhos_em_producao_count }} em produção
                            @endif
                        </p>
                        <div class="flex items-center gap-3">
                            <a href="{{ route('clientes.show', $cliente->id) }}" class="text-ateliah-500 hover:text-primary" title="Ver detalhes">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('clientes.editar_clientes', $cliente->id) }}" class="text-gray-400 hover:text-gray-600" title="Editar">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('clientes.destroy', $cliente->id) }}" method="POST" class="inline"
                                data-confirm="Tem certeza que deseja excluir permanentemente o cliente {{ $cliente->name }}? Esta ação não pode ser desfeita e remove dados pessoais, histórico de trabalhos e dados de faturamento relacionados.">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-error hover:opacity-70" title="Excluir">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="flex items-center justify-between">
            <p class="text-sm text-gray-500">
                Mostrando <span class="font-medium">{{ $clientes->firstItem() }}</span>
                a <span class="font-medium">{{ $clientes->lastItem() }}</span>
                de <span class="font-medium">{{ $clientes->total() }}</span> resultados
            </p>
            {{ $clientes->appends(request()->query())->links() }}
        </div>
    </div>
@endsection
