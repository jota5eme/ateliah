@extends('layout.app')

@section('title', 'Agenda - Ateliah')
@section('page-title', 'Agenda')
@section('page-subtitle', \Illuminate\Support\Carbon::parse($inicioSemana)->format('d/m') . ' — ' . \Illuminate\Support\Carbon::parse($fimSemana)->format('d/m'))

@section('page-actions')
    <a href="{{ route('agenda.index', ['semana' => $offset - 1]) }}"
        class="w-11 h-11 flex items-center justify-center rounded-xl border border-border text-gray-500 hover:bg-gray-50" title="Semana anterior">
        <i class="fas fa-chevron-left"></i>
    </a>
    <a href="{{ route('agenda.index') }}"
        class="h-11 px-4 flex items-center rounded-xl border border-border text-sm text-gray-600 hover:bg-gray-50">
        Hoje
    </a>
    <a href="{{ route('agenda.index', ['semana' => $offset + 1]) }}"
        class="w-11 h-11 flex items-center justify-center rounded-xl border border-border text-gray-500 hover:bg-gray-50" title="Próxima semana">
        <i class="fas fa-chevron-right"></i>
    </a>
@endsection

@section('content')
    @php $diasSemanaLabels = ['Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb', 'Dom']; @endphp
    <div class="grid grid-cols-1 md:grid-cols-7 gap-4">
        @foreach ($dias as $dia)
            @php $ehHoje = $dia['data']->isToday(); @endphp
            <div class="bg-white border rounded-2xl shadow-soft overflow-hidden {{ $ehHoje ? 'border-primary' : 'border-border' }}">
                <div class="px-4 py-3 border-b border-border {{ $ehHoje ? 'bg-ateliah-50' : '' }}">
                    <p class="text-xs font-semibold uppercase tracking-wide {{ $ehHoje ? 'text-primary' : 'text-gray-500' }}">
                        {{ $diasSemanaLabels[$dia['data']->dayOfWeekIso - 1] }}
                    </p>
                    <p class="text-lg font-bold {{ $ehHoje ? 'text-primary' : 'text-ateliah-900' }}">{{ $dia['data']->format('d/m') }}</p>
                </div>
                <div class="p-3 space-y-2 min-h-[100px]">
                    @forelse ($dia['eventos'] as $evento)
                        <a href="{{ route('trabalhos.show', $evento['trabalho']->id) }}"
                            class="block bg-ateliah-50 border border-ateliah-200 rounded-lg p-2.5 hover:bg-ateliah-100 transition">
                            <p class="text-xs font-semibold text-ateliah-900 truncate">
                                {{ $evento['trabalho']->pecas->pluck('tipo_peca_label')->implode(', ') ?: 'Trabalho #'.$evento['trabalho']->numero_trabalho }}
                            </p>
                            <p class="text-xs text-gray-500 truncate">{{ $evento['trabalho']->client->name ?? 'Cliente não informado' }}</p>
                            <span class="inline-block mt-1 px-2 py-0.5 text-[10px] font-semibold rounded-full {{ $evento['tipo'] === 'Entrega' ? 'bg-primary text-white' : 'bg-amber-100 text-amber-700' }}">
                                {{ $evento['tipo'] === 'Entrega' ? 'Entregar' : 'Prova' }}
                            </span>
                        </a>
                    @empty
                        <p class="text-xs text-gray-300 text-center py-4">—</p>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>
@endsection
