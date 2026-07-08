@extends('layout.app')

@section('title', 'Funcionários - Ateliah')
@section('page-title', 'Funcionários')
@section('page-subtitle', $funcionarios->total() . ' funcionário(s) cadastrado(s)')

@section('page-actions')
    @can('create', \App\Models\User::class)
        <a href="{{ route('funcionarios.cadastrar_funcionarios') }}"
            class="inline-flex items-center gap-2 h-11 px-5 rounded-xl bg-primary text-white text-sm font-medium shadow-sm hover:bg-primary-dark transition">
            <i class="fas fa-plus"></i> Novo Funcionário
        </a>
    @endcan
@endsection

@section('content')
    @php
        $cargoLabels = [
            'costureiro' => 'Costureiro(a)',
            'atendente' => 'Atendente',
            'gerente' => 'Gerente',
            'administrativo' => 'Administrativo',
        ];
        $nivelLabels = [
            'administrador' => 'Administrador',
            'gerente' => 'Gerente',
            'funcionario' => 'Atendente',
        ];
    @endphp

    <div class="space-y-6">
        @if (session('success'))
            <div class="bg-success/10 border border-success text-success p-4 rounded-xl" role="alert">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="bg-error/10 border border-error text-error p-4 rounded-xl" role="alert">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('funcionarios.index') }}" method="GET" class="relative max-w-sm">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fas fa-magnifying-glass text-gray-400 text-sm"></i>
            </div>
            <input type="text" name="search" value="{{ request('search') }}"
                class="block w-full h-11 pl-10 pr-3 border border-border rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-ateliah-500"
                placeholder="Buscar funcionário...">
        </form>

        @if ($funcionarios->isEmpty())
            <div class="bg-white border border-border rounded-2xl p-12 text-center">
                <i class="fas fa-id-badge text-3xl text-gray-300"></i>
                <h3 class="mt-3 text-sm font-medium text-ateliah-900">Nenhum funcionário encontrado</h3>
                <p class="mt-1 text-sm text-gray-500">
                    @if (request('search'))
                        Nenhum funcionário corresponde à sua busca "{{ request('search') }}".
                    @else
                        Cadastre o primeiro funcionário para começar.
                    @endif
                </p>
                @can('create', \App\Models\User::class)
                    <a href="{{ route('funcionarios.cadastrar_funcionarios') }}"
                        class="inline-flex items-center gap-2 mt-6 h-11 px-5 rounded-xl bg-primary text-white text-sm font-medium shadow-sm hover:bg-primary-dark transition">
                        <i class="fas fa-plus"></i> Novo Funcionário
                    </a>
                @endcan
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($funcionarios as $funcionario)
                    <div class="bg-white border border-border rounded-xl p-4 hover:shadow-soft transition">
                        <div class="flex items-start gap-3">
                            <div class="w-12 h-12 rounded-full bg-ateliah-100 text-primary flex items-center justify-center text-lg font-semibold flex-shrink-0 overflow-hidden">
                                @if ($funcionario->photo)
                                    <img class="w-12 h-12 object-cover" src="{{ asset('storage/' . $funcionario->photo) }}" alt="{{ $funcionario->name }}">
                                @else
                                    {{ strtoupper(substr($funcionario->name, 0, 1)) }}
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2">
                                    <p class="font-medium text-ateliah-900 truncate">{{ $funcionario->name }}</p>
                                </div>
                                <p class="text-xs text-gray-500 truncate">{{ $cargoLabels[$funcionario->cargo] ?? '---' }}</p>
                                <p class="text-xs text-primary font-semibold truncate">{{ $nivelLabels[$funcionario->nivel_acesso] ?? ucfirst($funcionario->nivel_acesso) }}</p>
                            </div>
                        </div>

                        <div class="mt-3 pt-3 border-t border-border space-y-1">
                            <p class="text-xs text-gray-500 truncate"><i class="fas fa-envelope w-4 text-ateliah-300"></i> {{ $funcionario->email }}</p>
                            <p class="text-xs text-gray-500 truncate"><i class="fas fa-phone w-4 text-ateliah-300"></i> {{ $funcionario->telefone ?? '---' }}</p>
                        </div>

                        <div class="flex items-center justify-between mt-3 pt-3 border-t border-border">
                            <p class="text-xs text-gray-500">
                                Desde {{ $funcionario->data_admissao ? \Carbon\Carbon::parse($funcionario->data_admissao)->format('d/m/Y') : '---' }}
                            </p>
                            <div class="flex items-center gap-3">
                                <a href="{{ route('funcionarios.show', $funcionario->id) }}" class="text-ateliah-500 hover:text-primary" title="Ver detalhes">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @can('update', $funcionario)
                                    <a href="{{ route('funcionarios.editar_funcionarios', $funcionario->id) }}" class="text-gray-400 hover:text-gray-600" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('funcionarios.destroy', $funcionario->id) }}" method="POST" class="inline"
                                        data-confirm="Tem certeza que deseja excluir este funcionário? Esta ação não pode ser desfeita.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-error hover:opacity-70" title="Excluir">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($funcionarios->hasPages())
                <div class="flex items-center justify-between">
                    <p class="text-sm text-gray-500">
                        Mostrando <span class="font-medium">{{ $funcionarios->firstItem() }}</span>
                        a <span class="font-medium">{{ $funcionarios->lastItem() }}</span>
                        de <span class="font-medium">{{ $funcionarios->total() }}</span> resultados
                    </p>
                    {{ $funcionarios->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
