@extends('layout.app')

@section('title', 'Ordens de Serviço Kanban')

@section('page-title', 'Quadro de Ordens de Serviço')
@section('styles')
    <link rel="stylesheet" href="{{ asset('css/kanban.css') }}">
    <style>
        /* Pequeno estilo para garantir que os botões de formulário nas ações não adicionem margem extra */
        .os-actions form {
            display: inline;
        }
    </style>
@endsection

@section('content')
    <div class="main-container">
        <div class="flex flex-1 overflow-y-auto">
            @if (Auth::check())
                @can('viewAny', \App\Models\Ordem::class)
                    {{--  view --}}

                    <div class="hidden md:flex md:flex-col w-72 border-r border-gray-200 bg-white rounded-lg shadow-lg mr-6">
                        <div class="pt-6 pb-2 px-4">
                            <h3 class="text-lg font-semibold text-gray-800"><i
                                    class="fas fa-cogs mr-2 text-indigo-600"></i>Funcionalidades</h3>
                        </div>
                        <div class="flex-1 px-4 py-2 overflow-y-auto">
                            <nav class="space-y-1">
                                <a href="{{ route('ordens_servicos.index') }}"
                                    class="flex items-center px-3 py-2 text-sm font-medium text-gray-700 rounded-md hover:bg-indigo-100 hover:text-indigo-600 group">
                                    <i class="fas fa-list-alt mr-3 text-gray-500 group-hover:text-indigo-500"></i>
                                    <span>Ordens Registradas</span>
                                </a>
                                <a href="{{ route('ordens_servicos.cadastrar_ordem') }}"
                                    class="flex items-center px-3 py-2 text-sm font-medium text-white bg-indigo-600 rounded-md group">
                                    <i class="fas fa-plus-circle mr-3"></i>
                                    <span>Nova Ordem de Serviço</span>
                                </a>
                                {{-- posso adicionar mais links aqui--}}
                            </nav>
                        </div>
                    </div>

                    <div class="flex flex-col flex-1">

                        <header class="header-bar">
                            
                            {{-- Formulário para os filtros de busca e responsável --}}
                            <form method="GET" action="{{ route('ordens_servicos.index') }}"
                                class="flex items-center space-x-4">
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-search text-gray-400"></i>
                                    </div>
                                    <input type="text" name="busca" placeholder="Buscar OS (ID, Cliente...)"
                                        value="{{ request('busca') }}"
                                        class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                </div>
                                <select name="responsavel_id"
                                    class="py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                    onchange="this.form.submit()">
                                    <option value="">Todos Responsáveis</option>
                                    @foreach ($funcionarios as $funcionario)
                                        <option value="{{ $funcionario->id }}"
                                            {{ request('responsavel_id') == $funcionario->id ? 'selected' : '' }}>
                                            {{ $funcionario->name }}
                                        </option>
                                    @endforeach
                                </select>

                                <a href="{{ route('ordens_servicos.cadastrar_ordem') }}"
                                    class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    <i class="fas fa-plus mr-2"></i> Nova OS
                                </a>
                            </form>
                        </header>


                        <main class="content-area flex-1 overflow-y-auto">
                            <div class="kanban-board">


                                @foreach ($statusColunas as $statusKey => $colunaConfig)
                                    <div class="kanban-column">
                                        <div class="kanban-column-header"
                                            style="border-color: {{ $colunaConfig['cor_borda'] }};">
                                            <h3 class="kanban-column-title" style="color: {{ $colunaConfig['cor_borda'] }};">
                                                <i class="{{ $colunaConfig['icone'] }} mr-2"></i>{{ $colunaConfig['titulo'] }}
                                            </h3>
                                            <span class="kanban-card-count {{ $colunaConfig['cor_fundo_count'] }} text-white">
                                                {{ $ordensPorStatus[$statusKey]->count() }}
                                            </span>
                                        </div>
                                        <div class="kanban-cards-container" data-status="{{ $statusKey }}">

                                            @forelse ($ordensPorStatus[$statusKey] as $ordem)
                                                <div class="kanban-card {{ $statusKey === 'finalizada' || $statusKey === 'cancelada' ? 'opacity-80' : '' }}"
                                                    style="border-left-color: {{ $colunaConfig['cor_borda'] }};"
                                                    data-id="{{ $ordem->id }}">
                                                    <div class="flex justify-between items-start mb-2">
                                                        <span class="os-id font-semibold">{{ $ordem->numero_os }}</span>

                                                        @if ($ordem->sub_status)
                                                            <span
                                                                class="text-xs px-2 py-0.5 rounded-full
                                                            @switch($ordem->sub_status)
                                                                @case('Nova') bg-blue-100 text-blue-700 @break
                                                                @case('Pendente') bg-blue-100 text-blue-700 @break
                                                                @case('Contatar') bg-orange-100 text-orange-700 @break
                                                                @case('Avisado') bg-emerald-100 text-emerald-700 @break
                                                                @default bg-gray-100 text-gray-700
                                                            @endswitch
                                                        ">{{ $ordem->sub_status }}</span>
                                                        @endif

                                                    </div>
                                                    <h4 class="os-cliente text-sm font-medium text-gray-800">
                                                        {{ $ordem->client->name ?? 'Cliente não informado' }}</h4>
                                                    <p class="os-descricao-curta text-xs text-gray-600 my-1">

                                                        {{ Str::limit($ordem->observacoes ?? 'Nenhuma descrição fornecida.', 120) }}
                                                    </p>
                                                    <div class="flex justify-between items-center text-xs text-gray-500 mb-3">
                                                        @if ($statusKey === 'finalizada' || $statusKey === 'cancelada')
                                                            <span>
                                                                <i class="far fa-calendar-check mr-1"></i>
                                                                {{ $statusKey === 'finalizada' ? 'Entregue' : 'Cancelada' }}:

                                                                {{ $ordem->data_finalizacao ? \Carbon\Carbon::parse($ordem->data_finalizacao)->format('d/m/y') : ($ordem->updated_at ? \Carbon\Carbon::parse($ordem->updated_at)->format('d/m/y') : 'N/D') }}
                                                            </span>
                                                        @else
                                                            <span>
                                                                <i class="far fa-calendar-alt mr-1"></i>
                                                                Entrega:
                                                                {{ $ordem->data_entrega_prevista ? \Carbon\Carbon::parse($ordem->data_entrega_prevista)->format('d/m/y') : 'N/D' }}
                                                            </span>
                                                        @endif
                                                        <span class="os-valor font-semibold">R$
                                                            {{ number_format($ordem->valor_total, 2, ',', '.') }}</span>
                                                    </div>
                                                    <div class="flex justify-between items-center">
                                                        <div class="os-responsavel flex items-center text-xs">
                                                            @if ($ordem->funcionario)
                                                                <img src="{{ asset('storage/' . $funcionario->photo) }}"
                                                                    alt="{{ $funcionario->name }}"
                                                                    class="w-6 h-6 rounded-full mr-2">
                                                                <span>{{ Str::words($ordem->funcionario->name, 2, '') }}</span>
                                                            @else
                                                                <span class="text-gray-400 italic">Não atribuído</span>
                                                            @endif
                                                        </div>
                                                        <div class="os-actions space-x-1">

                                                            <a href="{{ route('ordens_servicos.show', $ordem->id) }}"
                                                                class="text-blue-600 hover:text-blue-800"
                                                                title="Ver Detalhes"><i class="fas fa-eye"></i></a>

                                                            {{-- BOTÃO EDITAR --}}

                                                            @if (!in_array($statusKey, ['finalizada', 'cancelada']))
                                                                <a href="{{ route('ordens_servicos.editar_ordem', $ordem->id) }}"
                                                                    class="text-gray-500 hover:text-gray-700"
                                                                    title="Editar OS"><i class="fas fa-pencil-alt"></i></a>
                                                            @endif

                                                            {{-- BOTÃO MARCAR COMO ENTREGUE --}}
                                                            @if ($ordem->status === 'pronta_retirada')
                                                                <form
                                                                    action="{{ route('ordens_servicos.updateOrdemStatus', $ordem->id) }}"
                                                                    method="POST" class="inline">
                                                                    @csrf
                                                                    @method('PATCH')
                                                                    <input type="hidden" name="status" value="finalizada">

                                                                    <button type="submit"
                                                                        class="text-green-500 hover:text-green-700"
                                                                        title="Marcar como Entregue">
                                                                        <i class="fas fa-handshake"></i>
                                                                    </button>
                                                                </form>
                                                            @endif

                                                            {{-- BOTÃO CANCELAR OS --}}
                                                            @if (!in_array($statusKey, ['finalizada', 'cancelada', 'pronta_retirada']))
                                                                <form
                                                                    action="{{ route('ordens_servicos.updateOrdemStatus', $ordem->id) }}"
                                                                    method="POST" class="inline">
                                                                    @csrf
                                                                    @method('PATCH')
                                                                    <input type="hidden" name="status" value="cancelada">
                                                                    <button type="submit"
                                                                        class="text-red-500 hover:text-red-700"
                                                                        title="Cancelar OS"
                                                                        onclick="return confirm('Tem certeza que deseja cancelar esta OS?')">
                                                                        <i class="fas fa-times-circle"></i>
                                                                    </button>
                                                                </form>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            @empty

                                                <p class="text-xs text-gray-500 p-4 text-center">Nenhuma OS nesta etapa.</p>
                                            @endforelse
                                        </div>
                                    </div>
                                @endforeach

                            </div> <!-- Fim do kanban -->
                        </main>
                    </div>
                @else
                    <div class="alert alert-danger">
                        Você não tem permissão para acessar esta página.
                    </div>
                @endcan
            @else
                <div class="alert alert-warning">
                    Você precisa estar logado para acessar esta página.
                </div>
            @endif
        </div>
    </div>
@endsection

@section('js')

    <script src="{{ asset('js/ordens/kanban.js') }}"></script>

@endsection
