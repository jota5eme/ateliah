<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Configuracao;
use App\Models\Pagamento;
use App\Models\Peca;
use App\Models\TipoPeca;
use App\Models\TipoServico;
use App\Models\Trabalho;
use Illuminate\Http\Request;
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

    /**
     * Mesma definição de "recebido" usada em RecebimentoController: soma
     * pagamentos avulsos + sinal/adiantamento dos trabalhos abertos no
     * período (o sinal é dinheiro recebido, mas nunca vira uma linha em
     * `pagamentos`). Precisa ficar igual nos dois lugares — divergir aqui
     * faz o card do dashboard mostrar um número diferente da tela de
     * Recebimentos pro mesmo mês.
     */
    protected function getRecebidoNoMes(): float
    {
        $inicioMes = now()->startOfMonth();
        $fimMes = now()->endOfMonth();

        $pagamentos = Pagamento::whereBetween('data_pagamento', [$inicioMes->toDateString(), $fimMes->toDateString()])->sum('valor');
        $sinais = Trabalho::where('sinal_adiantamento', '>', 0)
            ->whereBetween('data_abertura', [$inicioMes->toDateString(), $fimMes->toDateString()])
            ->sum('sinal_adiantamento');

        return (float) ($pagamentos + $sinais);
    }

    protected function getPrecisaAtencao()
    {
        return Trabalho::with(['client', 'pecas.tipoPeca'])
            ->whereBetween('data_entrega_prevista', [now()->startOfDay(), now()->addDay()->endOfDay()])
            ->whereNotIn('status', ['entregue', 'cancelada'])
            ->orderBy('data_entrega_prevista')
            ->limit(5)
            ->get();
    }

    public function exibirClientes(Request $request): View
    {
        $query = Client::withCount('trabalhos')
            ->withCount(['trabalhos as trabalhos_em_producao_count' => function ($query) {
                $query->where('status', 'em_producao');
            }]);

        if ($request->filled('search')) {
            $termo = $request->input('search');
            $query->where(function ($q) use ($termo) {
                $q->where('name', 'LIKE', "%{$termo}%")
                    ->orWhere('telefone', 'LIKE', "%{$termo}%")
                    ->orWhere('email', 'LIKE', "%{$termo}%")
                    ->orWhere('cpf', 'LIKE', "%{$termo}%");
            });
        }

        $clientes = $query->orderBy('name')->paginate(9);

        return view('dashboard.clientes', compact('clientes'));
    }

    public function exibirConfiguracoes(): View
    {
        $podeGerenciar = auth()->user()->can('gerenciar-dashboard');
        $tiposServico = $podeGerenciar ? TipoServico::orderBy('nome')->get() : collect();
        $tiposPeca = $podeGerenciar ? TipoPeca::orderBy('nome')->get() : collect();
        $atelie = Configuracao::atual();

        return view('dashboard.configuracoes', compact('tiposServico', 'tiposPeca', 'atelie'));
    }
}
