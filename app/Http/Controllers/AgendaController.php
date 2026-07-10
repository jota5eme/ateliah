<?php

namespace App\Http\Controllers;

use App\Models\Trabalho;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    /**
     * A Agenda não tem tabela própria — "nasce dos trabalhos" (ver
     * prototipo/conceito.md, seção "7. Agenda"). Cada dia da semana mostra
     * os trabalhos com entrega ou prova marcada pra aquela data.
     */
    public function index(Request $request)
    {
        $offset = (int) $request->query('semana', 0);
        $inicioSemana = Carbon::now()->startOfWeek(Carbon::MONDAY)->addWeeks($offset);
        $fimSemana = $inicioSemana->copy()->endOfWeek(Carbon::SUNDAY);

        $trabalhos = Trabalho::with('client', 'pecas.tipoPeca')
            ->where('status', '!=', 'cancelada')
            ->where(function ($query) use ($inicioSemana, $fimSemana) {
                $query->whereBetween('data_entrega_prevista', [$inicioSemana->toDateString(), $fimSemana->toDateString()])
                    ->orWhereBetween('data_prova', [$inicioSemana->toDateString(), $fimSemana->toDateString()]);
            })
            ->get();

        $dias = collect();
        for ($i = 0; $i < 7; $i++) {
            $data = $inicioSemana->copy()->addDays($i);
            $eventos = collect();

            foreach ($trabalhos as $trabalho) {
                if ($trabalho->data_entrega_prevista && Carbon::parse($trabalho->data_entrega_prevista)->isSameDay($data)) {
                    $eventos->push(['trabalho' => $trabalho, 'tipo' => 'Entrega']);
                }
                if ($trabalho->data_prova && Carbon::parse($trabalho->data_prova)->isSameDay($data)) {
                    $eventos->push(['trabalho' => $trabalho, 'tipo' => 'Prova']);
                }
            }

            $dias->push([
                'data' => $data,
                'eventos' => $eventos->sortBy(fn ($evento) => $evento['tipo'])->values(),
            ]);
        }

        return view('agenda.index', compact('dias', 'inicioSemana', 'fimSemana', 'offset'));
    }
}
