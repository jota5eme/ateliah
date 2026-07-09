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
    <a href="{{ route('trabalhos.cadastrar_trabalho') }}"
        class="h-11 px-4 flex items-center gap-2 rounded-xl bg-primary text-white text-sm font-medium shadow-sm hover:bg-primary-dark">
        <i class="fas fa-plus"></i> Novo Trabalho
    </a>
@endsection

@section('content')
    @php
        $diasSemanaLabels = ['Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb', 'Dom'];
        // Paleta cíclica só pra diferenciar visualmente compromissos vizinhos —
        // a cor não tem significado (não é Entrega x Prova), como no protótipo.
        $paletaCores = [
            ['bg-violet-100', 'text-violet-900'],
            ['bg-pink-100', 'text-pink-900'],
            ['bg-emerald-100', 'text-emerald-900'],
            ['bg-amber-100', 'text-amber-900'],
            ['bg-orange-100', 'text-orange-900'],
            ['bg-sky-100', 'text-sky-900'],
        ];
    @endphp
    <div class="bg-white border border-border rounded-2xl shadow-soft overflow-hidden">
        <div class="grid grid-cols-1 md:grid-cols-7">
            @foreach ($dias as $dia)
                @php $ehHoje = $dia['data']->isToday(); @endphp
                <div class="text-center py-2.5 border-b border-l first:border-l-0 border-border {{ $ehHoje ? 'bg-ateliah-50' : '' }}">
                    <p class="text-xs font-semibold uppercase tracking-wide {{ $ehHoje ? 'text-primary' : 'text-gray-500' }}">
                        {{ $diasSemanaLabels[$dia['data']->dayOfWeekIso - 1] }} {{ $dia['data']->day }}
                    </p>
                </div>
            @endforeach
        </div>

        <div class="grid grid-cols-1 md:grid-cols-7 min-h-[420px]">
            @foreach ($dias as $dia)
                <div class="p-2 space-y-2 border-l first:border-l-0 border-border">
                    @foreach ($dia['eventos'] as $evento)
                        @php [$bg, $text] = $paletaCores[$evento['trabalho']->id % count($paletaCores)]; @endphp
                        <a href="{{ route('trabalhos.show', $evento['trabalho']->id) }}"
                            class="block {{ $bg }} {{ $text }} rounded-xl p-3 hover:opacity-80 transition">
                            <p class="text-xs font-semibold truncate">
                                {{ $evento['trabalho']->pecas->pluck('tipo_peca_label')->implode(', ') ?: 'Trabalho #'.$evento['trabalho']->numero_trabalho }}
                            </p>
                            <p class="text-xs truncate opacity-80">{{ $evento['trabalho']->client->name ?? 'Cliente não informado' }}</p>
                            <p class="text-[11px] font-medium mt-1">{{ $evento['tipo'] === 'Entrega' ? 'Entregar' : 'Prova' }}</p>
                        </a>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
@endsection
