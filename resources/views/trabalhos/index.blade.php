@extends('layout.app')

@section('title', 'Trabalhos - Ateliah')

@section('page-title', 'Trabalhos')
@section('page-subtitle', 'Acompanhe cada pedido do recebimento até a entrega.')

@section('page-actions')
    <a href="{{ route('trabalhos.cadastrar_trabalho') }}"
        class="inline-flex items-center gap-2 h-11 px-5 rounded-xl bg-primary text-white text-sm font-medium shadow-sm hover:bg-primary-dark transition">
        <i class="fas fa-plus"></i> Novo Trabalho
    </a>
@endsection

@section('content')
    <div id="kanban-status-url-template" data-url-template="{{ route('trabalhos.updateTrabalhoStatus', ['trabalho' => 'TRABALHO_ID']) }}" class="hidden"></div>

    @if (session('success'))
        <div class="mb-4 bg-success/10 border border-success text-success p-4 rounded-xl" role="alert">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="mb-4 bg-error/10 border border-error text-error p-4 rounded-xl" role="alert">
            {{ session('error') }}
        </div>
    @endif
    @if (session('info'))
        <div class="mb-4 bg-ateliah-50 border border-ateliah-200 text-ateliah-700 p-4 rounded-xl" role="alert">
            {{ session('info') }}
        </div>
    @endif

    <form method="GET" action="{{ route('trabalhos.index') }}" class="flex flex-wrap items-center gap-3 mb-6">
        <div class="relative flex-1 min-w-[220px] max-w-sm">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fas fa-magnifying-glass text-gray-400 text-sm"></i>
            </div>
            <input type="text" name="busca" placeholder="Buscar trabalho, cliente..." value="{{ request('busca') }}"
                class="block w-full h-11 pl-10 pr-3 border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
        </div>
        <select name="responsavel_id" onchange="this.form.submit()"
            class="h-11 px-3 border border-border bg-white rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
            <option value="">Todos responsáveis</option>
            @foreach ($funcionarios as $funcionario)
                <option value="{{ $funcionario->id }}" {{ request('responsavel_id') == $funcionario->id ? 'selected' : '' }}>
                    {{ $funcionario->name }}
                </option>
            @endforeach
        </select>
    </form>

    <div class="flex gap-5 items-start overflow-x-auto pb-2">
        @foreach ($statusColunas as $statusKey => $colunaConfig)
            <div class="bg-ateliah-50/60 rounded-2xl p-3 w-80 flex-shrink-0">
                <div class="flex items-center justify-between px-2 py-1 mb-3">
                    <h3 class="text-sm font-semibold flex items-center gap-2" style="color: {{ $colunaConfig['cor_borda'] }};">
                        <i class="{{ $colunaConfig['icone'] }}"></i>{{ $colunaConfig['titulo'] }}
                        @if ($statusKey === 'entregue')
                            <span class="text-[10px] font-normal text-gray-400" title="Mostrando só os últimos 60 dias. Trabalhos mais antigos continuam no histórico do cliente.">
                                (60 dias)
                            </span>
                        @endif
                    </h3>
                    <span class="text-xs font-semibold text-white rounded-full w-6 h-6 flex items-center justify-center {{ $colunaConfig['cor_fundo_count'] }}">
                        {{ $trabalhosPorStatus[$statusKey]->count() }}
                    </span>
                </div>

                <div class="kanban-cards-container space-y-3 min-h-[60px] max-h-[calc(100vh-18rem)] overflow-y-auto pr-1" data-status="{{ $statusKey }}" data-cor-borda="{{ $colunaConfig['cor_borda'] }}">
                    @forelse ($trabalhosPorStatus[$statusKey] as $trabalho)
                        <div class="kanban-card bg-white rounded-xl shadow-soft border-l-4 p-4"
                            style="border-left-color: {{ $colunaConfig['cor_borda'] }};"
                            data-id="{{ $trabalho->id }}">
                            <p class="font-semibold text-sm text-ateliah-900">{{ $trabalho->client->name ?? 'Cliente não informado' }}</p>
                            <p class="text-xs text-gray-400 mb-3">Trabalho #{{ $trabalho->numero_trabalho }}</p>

                            <ul class="text-xs text-gray-600 space-y-1 mb-3">
                                @foreach ($trabalho->pecas->take(2) as $peca)
                                    <li class="flex items-center gap-1.5">
                                        @if ($peca->ilustracao)
                                            <img src="{{ $peca->ilustracao }}" alt="" class="w-4 h-4 object-contain flex-shrink-0">
                                        @else
                                            <i class="fas fa-shirt text-ateliah-300 text-[10px]"></i>
                                        @endif
                                        {{ $peca->tipo_peca_label }}
                                    </li>
                                @endforeach
                                @if ($trabalho->pecas->count() > 2)
                                    <li class="text-ateliah-500 font-medium">+{{ $trabalho->pecas->count() - 2 }} peça(s)</li>
                                @endif
                                @if ($trabalho->pecas->isEmpty())
                                    <li class="italic text-gray-400">Nenhuma peça cadastrada</li>
                                @endif
                            </ul>

                            <div class="flex justify-between items-center text-xs text-gray-500 mb-3">
                                <span>
                                    <i class="far fa-calendar mr-1"></i>
                                    {{ $trabalho->data_entrega_prevista ? \Carbon\Carbon::parse($trabalho->data_entrega_prevista)->format('d/m') : 'N/D' }}
                                </span>
                                <span class="font-semibold text-ateliah-900">R$ {{ number_format($trabalho->valor_total, 2, ',', '.') }}</span>
                            </div>

                            <div class="flex justify-between items-center pt-2 border-t border-border">
                                <span class="text-xs text-gray-400">
                                    {{ $trabalho->funcionario ? Str::words($trabalho->funcionario->name, 2, '') : 'Não atribuído' }}
                                </span>
                                <div class="flex items-center gap-2 text-sm">
                                    <a href="{{ route('trabalhos.show', $trabalho->id) }}" class="text-ateliah-500 hover:text-ateliah-700" title="Ver detalhes">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if (!in_array($statusKey, ['entregue', 'cancelada']))
                                        <a href="{{ route('trabalhos.editar_trabalho', $trabalho->id) }}" class="editar-link text-gray-400 hover:text-gray-600" title="Editar">
                                            <i class="fas fa-pencil-alt"></i>
                                        </a>
                                    @endif
                                    @if ($statusKey === 'pronto')
                                        <button type="button" class="kanban-status-btn text-success hover:opacity-70" data-status="entregue" title="Marcar como Entregue">
                                            <i class="fas fa-handshake"></i>
                                        </button>
                                    @endif
                                    @if (!in_array($statusKey, ['entregue', 'cancelada']))
                                        <button type="button" class="kanban-status-btn text-error hover:opacity-70" data-status="cancelada"
                                            data-confirm-msg="Tem certeza que deseja cancelar este Trabalho?" title="Cancelar Trabalho">
                                            <i class="fas fa-times-circle"></i>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-gray-400 p-4 text-center">Nenhum trabalho nesta etapa.</p>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>
@endsection

@section('js')
    @vite(['resources/js/pages/kanban-drag.js'])
@endsection
