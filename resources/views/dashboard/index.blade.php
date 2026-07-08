@extends('layout.app')

@section('title', 'Meu Ateliê - Ateliah')
@section('page-title', 'Olá, '.explode(' ', Auth::user()->name)[0].'! 🌿')
@section('page-subtitle', 'Seu ateliê hoje')

@php
    // Cache-busting por mtime, pra evitar que o navegador prenda uma versão
    // antiga desses ícones depois que o arquivo é substituído.
    $iconeVersao = fn (string $nome) => asset("img/{$nome}").'?v='.(file_exists(public_path("img/{$nome}")) ? filemtime(public_path("img/{$nome}")) : '1');
@endphp

@section('content')
    <div class="space-y-6">
        {{-- 3 cards de resumo --}}
        <section class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div class="bg-white border border-border rounded-2xl shadow-soft p-5 flex items-center gap-4">
                <img src="{{ $iconeVersao('icon-carretel.png') }}" alt="" class="w-14 h-14 object-contain flex-shrink-0">
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Peças em andamento</p>
                    <p class="text-3xl font-bold text-ateliah-900 mt-1">{{ $pecasEmProducao }}</p>
                    <a href="{{ route('trabalhos.index') }}" class="text-xs font-semibold text-primary hover:underline">Ver trabalhos</a>
                </div>
            </div>
            <div class="bg-white border border-border rounded-2xl shadow-soft p-5 flex items-center gap-4">
                <img src="{{ $iconeVersao('icon-pacote.png') }}" alt="" class="w-14 h-14 object-contain flex-shrink-0">
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Entregas próximas</p>
                    <p class="text-3xl font-bold text-ateliah-900 mt-1">{{ $entregasProximas }}</p>
                    <a href="{{ route('agenda.index') }}" class="text-xs font-semibold text-primary hover:underline">Ver agenda</a>
                </div>
            </div>
            <div class="bg-white border border-border rounded-2xl shadow-soft p-5 flex items-center gap-4">
                <img src="{{ $iconeVersao('icon-carteira.png') }}" alt="" class="w-14 h-14 object-contain flex-shrink-0">
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Recebido este mês</p>
                    <p class="text-3xl font-bold text-ateliah-900 mt-1">R$ {{ number_format($recebidoNoMes, 2, ',', '.') }}</p>
                    <a href="{{ route('recebimentos.index') }}" class="text-xs font-semibold text-primary hover:underline">Ver recebimentos</a>
                </div>
            </div>
        </section>

        {{-- Precisa de atenção + Novo trabalho --}}
        <section class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white border border-border rounded-2xl shadow-soft overflow-hidden">
                <div class="px-6 py-4 border-b border-border flex justify-between items-center">
                    <h3 class="text-sm font-semibold text-ateliah-900">Precisa de atenção</h3>
                    <a href="{{ route('trabalhos.index') }}" class="text-xs font-medium text-primary hover:underline">Ver todos</a>
                </div>
                <ul class="divide-y divide-border">
                    @forelse ($precisaAtencao as $trabalho)
                        @php
                            $ehHoje = \Carbon\Carbon::parse($trabalho->data_entrega_prevista)->isToday();
                            $primeiraPeca = $trabalho->pecas->first();
                            $pecaLabel = $primeiraPeca->tipo_peca_label ?? 'Trabalho #'.$trabalho->numero_trabalho;
                        @endphp
                        <li>
                            <a href="{{ route('trabalhos.show', $trabalho->id) }}" class="flex items-center gap-4 px-6 py-4 hover:bg-gray-50">
                                <div class="w-12 h-12 flex items-center justify-center flex-shrink-0">
                                    @if ($primeiraPeca && $primeiraPeca->ilustracao)
                                        <img src="{{ $primeiraPeca->ilustracao }}" alt="" class="max-w-full max-h-full object-contain">
                                    @else
                                        <div class="w-11 h-11 flex items-center justify-center rounded-xl {{ $ehHoje ? 'bg-primary/10' : 'bg-amber-100' }}">
                                            <i class="fas fa-shirt {{ $ehHoje ? 'text-primary' : 'text-amber-600' }}"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-semibold text-ateliah-900">{{ $pecaLabel }} - {{ $trabalho->client->name ?? 'Cliente não informado' }}</p>
                                    <p class="text-xs text-gray-500">Entrega {{ $ehHoje ? 'hoje' : 'amanhã' }}</p>
                                </div>
                                <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $ehHoje ? 'bg-primary/10 text-primary' : 'bg-amber-100 text-amber-700' }}">
                                    {{ $ehHoje ? 'Hoje' : 'Amanhã' }}
                                </span>
                            </a>
                        </li>
                    @empty
                        <li class="px-6 py-10 text-center text-sm text-gray-400">Nenhuma entrega para hoje ou amanhã. 🎉</li>
                    @endforelse
                </ul>
            </div>

            <a href="{{ route('trabalhos.cadastrar_trabalho') }}"
                class="flex flex-col items-center justify-center gap-3 bg-primary hover:bg-primary-dark transition rounded-2xl shadow-soft text-white p-8 text-center">
                <span class="w-14 h-14 flex items-center justify-center rounded-full bg-white/15 text-2xl">
                    <i class="fas fa-plus"></i>
                </span>
                <span class="text-lg font-semibold">Novo trabalho</span>
            </a>
        </section>
    </div>
@endsection
