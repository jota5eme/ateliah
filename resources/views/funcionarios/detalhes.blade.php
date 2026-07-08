@extends('layout.app')

@section('title', $funcionario->name . ' - Ateliah')
@section('page-title', 'Funcionário / ' . $funcionario->name)

@php
    $cargoLabels = [
        'costureiro' => 'Costureiro(a)',
        'atendente' => 'Atendente',
        'gerente' => 'Gerente',
        'administrativo' => 'Administrativo',
    ];
    $departamentoLabels = [
        'producao' => 'Produção',
        'atendimento' => 'Atendimento',
        'administrativo' => 'Administrativo',
    ];
    $nivelLabels = [
        'administrador' => 'Administrador',
        'gerente' => 'Gerente',
        'funcionario' => 'Atendente',
    ];
@endphp

@section('content')

    @if (session('success'))
        <div class="bg-success/10 border border-success text-success p-4 rounded-xl mb-4" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="space-y-6">
        {{-- Cabeçalho: avatar + dados (sem cartão) + nível de acesso (cartão à parte) --}}
        <div class="flex flex-wrap items-center gap-6 justify-between">
            <div class="flex items-center gap-4">
                <div class="w-20 h-20 rounded-full bg-ateliah-100 text-primary flex items-center justify-center text-2xl font-semibold flex-shrink-0 overflow-hidden">
                    @if ($funcionario->photo)
                        <img class="w-20 h-20 object-cover" src="{{ asset('storage/' . $funcionario->photo) }}" alt="{{ $funcionario->name }}">
                    @else
                        {{ strtoupper(substr($funcionario->name, 0, 1)) }}
                    @endif
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <p class="text-lg font-semibold text-ateliah-900">{{ $funcionario->name }}</p>
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-ateliah-100 text-primary">
                            {{ $cargoLabels[$funcionario->cargo] ?? '---' }}
                        </span>
                    </div>
                    <p class="text-xs text-gray-500">Membro desde {{ $funcionario->created_at->format('d/m/Y') }}</p>
                    <p class="text-sm text-gray-600 mt-1">
                        <i class="fas fa-phone text-ateliah-300 mr-1"></i>{{ $funcionario->telefone ?? '---' }}
                    </p>
                    <p class="text-sm text-gray-600">
                        <i class="fas fa-envelope text-ateliah-300 mr-1"></i>{{ $funcionario->email ?? '---' }}
                    </p>
                </div>
            </div>
            <div class="bg-white border border-border rounded-2xl shadow-soft px-8 py-5 text-center">
                <p class="text-lg font-semibold text-primary">{{ $nivelLabels[$funcionario->nivel_acesso] ?? ucfirst($funcionario->nivel_acesso) }}</p>
                <p class="text-xs text-gray-500">Nível de acesso</p>
            </div>
        </div>

        {{-- Dados --}}
        <div class="bg-white border border-border rounded-2xl shadow-soft p-6 space-y-6">
            <div>
                <h3 class="text-sm font-semibold text-ateliah-900 mb-3"><i class="fas fa-id-card-alt mr-2 text-ateliah-300"></i>Informações Pessoais</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-sm">
                    <div>
                        <p class="text-gray-500">Usuário (login)</p>
                        <p class="font-medium text-gray-800">{{ $funcionario->usuario }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">CPF</p>
                        <p class="font-medium text-gray-800">{{ $funcionario->cpf ?? '---' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Data de Nascimento</p>
                        <p class="font-medium text-gray-800">{{ $funcionario->data_nascimento ? \Carbon\Carbon::parse($funcionario->data_nascimento)->format('d/m/Y') : '---' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Gênero</p>
                        <p class="font-medium text-gray-800">{{ $funcionario->genero ? ucfirst(str_replace('_', ' ', $funcionario->genero)) : '---' }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <p class="text-gray-500">Endereço</p>
                        <p class="font-medium text-gray-800">
                            {{ $funcionario->endereco ?? '---' }}
                            @if ($funcionario->cidade || $funcionario->estado)
                                — {{ $funcionario->cidade }}{{ $funcionario->cidade && $funcionario->estado ? '/' : '' }}{{ $funcionario->estado }}
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <div class="border-t border-border pt-6">
                <h3 class="text-sm font-semibold text-ateliah-900 mb-3"><i class="fas fa-briefcase mr-2 text-ateliah-300"></i>Informações Profissionais</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-sm">
                    <div>
                        <p class="text-gray-500">Cargo</p>
                        <p class="font-medium text-gray-800">{{ $cargoLabels[$funcionario->cargo] ?? '---' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Departamento</p>
                        <p class="font-medium text-gray-800">{{ $departamentoLabels[$funcionario->departamento] ?? '---' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Data de Admissão</p>
                        <p class="font-medium text-gray-800">{{ $funcionario->data_admissao ? \Carbon\Carbon::parse($funcionario->data_admissao)->format('d/m/Y') : '---' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Salário</p>
                        <p class="font-medium text-gray-800">{{ $funcionario->salario ? 'R$ ' . number_format($funcionario->salario, 2, ',', '.') : '---' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-4">
            <a href="{{ route('funcionarios.index') }}"
                class="px-6 py-2.5 text-sm font-medium text-gray-700 bg-white border border-border rounded-xl hover:bg-gray-50">
                Voltar
            </a>
            @can('update', $funcionario)
                <a href="{{ route('funcionarios.editar_funcionarios', $funcionario->id) }}"
                    class="px-6 py-2.5 text-sm font-medium text-white bg-primary rounded-xl shadow-sm hover:bg-primary-dark">
                    <i class="fas fa-edit mr-2"></i>Editar
                </a>
            @endcan
        </div>
    </div>

@endsection
