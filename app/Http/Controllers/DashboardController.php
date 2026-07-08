<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Peca;
use App\Models\TipoServico;
use App\Models\Trabalho;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $pecasEmProducao = $this->getPecasEmProducao();
        $entregasProximas = $this->getEntregasProximas();
        $recebidoNoMes = $this->getRecebidoNoMes();
        $precisaAtencao = $this->getPrecisaAtencao();

        return view('dashboard.index', compact(
            'pecasEmProducao',
            'entregasProximas',
            'recebidoNoMes',
            'precisaAtencao',
        ));
    }

    protected function getPecasEmProducao(): int
    {
        return Peca::whereHas('trabalho', function ($query) {
            $query->where('status', 'em_producao');
        })->count();
    }

    protected function getEntregasProximas(): int
    {
        return Trabalho::whereBetween('data_entrega_prevista', [now()->startOfDay(), now()->addDays(3)->endOfDay()])
            ->whereNotIn('status', ['entregue', 'cancelada'])
            ->count();
    }

    protected function getRecebidoNoMes(): float
    {
        return (float) DB::table('pagamentos')
            ->whereBetween('data_pagamento', [now()->startOfMonth(), now()->endOfMonth()])
            ->sum('valor');
    }

    protected function getPrecisaAtencao()
    {
        return Trabalho::with(['client', 'pecas'])
            ->whereBetween('data_entrega_prevista', [now()->startOfDay(), now()->addDay()->endOfDay()])
            ->whereNotIn('status', ['entregue', 'cancelada'])
            ->orderBy('data_entrega_prevista')
            ->limit(5)
            ->get();
    }

    public function exibirClientes(): View
    {
        $clientes = Client::withCount('trabalhos')
            ->withCount(['trabalhos as trabalhos_em_producao_count' => function ($query) {
                $query->where('status', 'em_producao');
            }])
            ->orderBy('name')
            ->paginate(9);

        return view('dashboard.clientes', compact('clientes'));
    }

    public function exibirConfiguracoes(): View
    {
        $tiposServico = TipoServico::orderBy('nome')->get();

        return view('dashboard.configuracoes', compact('tiposServico'));
    }
}
