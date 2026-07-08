@extends('layout.app')

@section('title', $cliente->name . ' - Ateliah')
@section('page-title', 'Cliente / ' . $cliente->name)

@php
    $mesesAbrev = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
    $clienteDesde = $mesesAbrev[$cliente->created_at->month - 1] . '/' . $cliente->created_at->format('Y');
    $totalGasto = $cliente->trabalhos->where('status', '!=', 'cancelada')->sum('valor_total');
@endphp

@section('content')

    @if (session()->has('success'))
        <div class="bg-success/10 border border-success text-success px-4 py-3 rounded-xl relative mb-4" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="space-y-6">
        {{-- Cabeçalho: avatar + dados (sem cartão) + estatísticas (cartão à parte) --}}
        <div class="flex flex-wrap items-center gap-6 justify-between">
            <div class="flex items-center gap-4">
                <div class="w-20 h-20 rounded-full bg-ateliah-100 text-primary flex items-center justify-center text-2xl font-semibold flex-shrink-0">
                    {{ strtoupper(substr($cliente->name, 0, 1)) }}
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <p class="text-lg font-semibold text-ateliah-900">{{ $cliente->name }}</p>
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $cliente->ativo ? 'bg-success/10 text-success' : 'bg-gray-100 text-gray-600' }}">
                            {{ $cliente->ativo ? 'Ativo' : 'Inativo' }}
                        </span>
                    </div>
                    <p class="text-xs text-gray-500">Cliente desde: {{ $clienteDesde }}</p>
                    <p class="text-sm text-gray-600 mt-1">
                        <i class="fas fa-phone text-ateliah-300 mr-1"></i>{{ $cliente->telefone ?? '---' }}
                    </p>
                    <p class="text-sm text-gray-600">
                        <i class="fas fa-envelope text-ateliah-300 mr-1"></i>{{ $cliente->email ?? '---' }}
                    </p>
                </div>
            </div>
            <div class="bg-white border border-border rounded-2xl shadow-soft px-8 py-5 text-center">
                <p class="text-2xl font-bold text-ateliah-900">{{ $cliente->trabalhos->count() }}</p>
                <p class="text-xs text-gray-500 mb-2">Trabalhos realizados</p>
                <p class="text-lg font-semibold text-primary">R$ {{ number_format($totalGasto, 2, ',', '.') }}</p>
                <p class="text-xs text-gray-500">Total gasto</p>
            </div>
        </div>

        {{-- Abas --}}
        <div class="bg-white border border-border rounded-2xl shadow-soft overflow-hidden">
            <div class="flex border-b border-border px-2" role="tablist">
                <button type="button" data-tab="dados" class="cliente-tab-btn active px-5 py-3 text-sm font-medium border-b-2 border-primary text-primary">Dados</button>
                <button type="button" data-tab="medidas" class="cliente-tab-btn px-5 py-3 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700">Medidas</button>
                <button type="button" data-tab="historico" class="cliente-tab-btn px-5 py-3 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700">Histórico</button>
                <button type="button" data-tab="observacoes" class="cliente-tab-btn px-5 py-3 text-sm font-medium border-b-2 border-transparent text-gray-500 hover:text-gray-700">Observações</button>
            </div>

            <div class="p-6">
                {{-- Dados --}}
                <div data-tab-panel="dados" class="cliente-tab-panel">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-sm">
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
                    </div>
                </div>

                {{-- Medidas --}}
                <div data-tab-panel="medidas" class="cliente-tab-panel hidden">
                    <div class="space-y-2">
                        @forelse ($cliente->medidas as $medida)
                            <div class="flex items-center justify-between text-sm border-b border-border pb-2">
                                <span class="text-gray-700"><span class="font-medium">{{ $medida->nome_medida }}</span> — {{ $medida->valor }}</span>
                                <form method="POST" action="{{ route('clientes.medidas.destroy', [$cliente->id, $medida->id]) }}"
                                    data-confirm="Remover esta medida?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-error hover:opacity-70" title="Remover medida">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">Nenhuma medida registrada para este cliente.</p>
                        @endforelse
                    </div>

                    <form method="POST" action="{{ route('clientes.medidas.store', $cliente->id) }}"
                        class="mt-4 grid grid-cols-1 sm:grid-cols-[1fr_1fr_auto] gap-3 items-end border-t border-border pt-4">
                        @csrf
                        <div>
                            <label for="nome_medida" class="block text-xs font-medium text-gray-700">Medida</label>
                            <input type="text" name="nome_medida" id="nome_medida" required placeholder="Ex: Cintura"
                                class="mt-1 block w-full border-border rounded-lg shadow-sm focus:ring-primary focus:border-primary sm:text-sm p-2">
                        </div>
                        <div>
                            <label for="valor" class="block text-xs font-medium text-gray-700">Valor</label>
                            <input type="text" name="valor" id="valor" required placeholder="Ex: 80cm"
                                class="mt-1 block w-full border-border rounded-lg shadow-sm focus:ring-primary focus:border-primary sm:text-sm p-2">
                        </div>
                        <button type="submit"
                            class="h-[38px] px-4 text-sm font-medium text-white bg-primary border border-transparent rounded-lg shadow-sm hover:bg-primary-dark">
                            <i class="fas fa-plus mr-1"></i>Adicionar
                        </button>
                    </form>
                </div>

                {{-- Histórico --}}
                <div data-tab-panel="historico" class="cliente-tab-panel hidden">
                    @php
                        $statusCores = [
                            'recebido' => 'bg-blue-100 text-blue-700',
                            'em_producao' => 'bg-amber-100 text-amber-700',
                            'pronto' => 'bg-emerald-100 text-emerald-700',
                            'entregue' => 'bg-success/10 text-success',
                            'cancelada' => 'bg-error/10 text-error',
                        ];
                    @endphp
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="text-left text-gray-500 border-b border-border">
                                    <th class="py-2 pr-4">Trabalho</th>
                                    <th class="py-2 pr-4">Serviços</th>
                                    <th class="py-2 pr-4">Data</th>
                                    <th class="py-2 pr-4 text-right">Valor</th>
                                    <th class="py-2 pl-4">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($cliente->trabalhos as $trabalho)
                                    @php
                                        $servicos = $trabalho->pecas->flatMap->servicos->map(fn ($s) => $s->tipoServico->nome ?? 'Serviço')->implode(', ');
                                    @endphp
                                    <tr class="border-b border-border">
                                        <td class="py-2 pr-4 font-medium">
                                            <a href="{{ route('trabalhos.show', $trabalho->id) }}" class="text-primary hover:underline">
                                                #{{ $trabalho->numero_trabalho }}
                                            </a>
                                        </td>
                                        <td class="py-2 pr-4 text-gray-600">{{ $servicos ?: '---' }}</td>
                                        <td class="py-2 pr-4">{{ \Carbon\Carbon::parse($trabalho->data_abertura)->format('d/m/Y') }}</td>
                                        <td class="py-2 pr-4 text-right">R$ {{ number_format($trabalho->valor_total, 2, ',', '.') }}</td>
                                        <td class="py-2 pl-4">
                                            <span class="px-2 py-0.5 text-xs font-semibold rounded-full {{ $statusCores[$trabalho->status] ?? 'bg-ateliah-100 text-ateliah-700' }}">{{ $trabalho->status_label }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-4 text-center text-gray-500">Nenhum Trabalho registrado para este cliente.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if ($cliente->trabalhos->isNotEmpty())
                        <div class="text-center pt-4">
                            <a href="{{ route('trabalhos.index') }}" class="text-sm font-medium text-primary hover:underline">Ver todos os trabalhos</a>
                        </div>
                    @endif
                </div>

                {{-- Observações --}}
                <div data-tab-panel="observacoes" class="cliente-tab-panel hidden">
                    @if ($cliente->observacoes)
                        <p class="text-sm text-gray-800 whitespace-pre-line">{{ $cliente->observacoes }}</p>
                    @else
                        <p class="text-sm text-gray-500">Nenhuma observação registrada para este cliente.</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-4">
            <a href="{{ route('dashboard.clientes') }}"
                class="px-6 py-2.5 text-sm font-medium text-gray-700 bg-white border border-border rounded-xl hover:bg-gray-50">
                Voltar
            </a>
            <a href="{{ route('clientes.editar_clientes', $cliente->id) }}"
                class="px-6 py-2.5 text-sm font-medium text-white bg-primary rounded-xl shadow-sm hover:bg-primary-dark">
                <i class="fas fa-edit mr-2"></i>Editar
            </a>
        </div>
    </div>

    <script>
        document.querySelectorAll('.cliente-tab-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                document.querySelectorAll('.cliente-tab-btn').forEach(function (b) {
                    b.classList.remove('active', 'border-primary', 'text-primary');
                    b.classList.add('border-transparent', 'text-gray-500');
                });
                btn.classList.add('active', 'border-primary', 'text-primary');
                btn.classList.remove('border-transparent', 'text-gray-500');

                document.querySelectorAll('.cliente-tab-panel').forEach(function (panel) {
                    panel.classList.toggle('hidden', panel.dataset.tabPanel !== btn.dataset.tab);
                });
            });
        });
    </script>

@endsection
