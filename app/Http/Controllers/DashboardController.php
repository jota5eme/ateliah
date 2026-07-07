<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\ItemServico;
use App\Models\Ordem;
use App\Models\TipoServico;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {

        $statusTotal = $this->getStatusTotal();
        $percentualServicos = $this->getTiposServicosMaisRealizados();
        $grupoStatus = $statusTotal;
        $ordensRecentes = $this->getOrdemRecentes();
        $clientesRecemCriados = $this->getClientesRecemCriados();

        return view('dashboard.index', compact('clientesRecemCriados', 'ordensRecentes', 'grupoStatus', 'percentualServicos'));
    }

    protected function getOrdemRecentes()
    {
        $ordensRecentes = Ordem::orderBy('created_at', 'desc')->limit(3)->get();

        return $ordensRecentes;
    }

    protected function getStatusTotal()
    {
        // Garante que todo status conhecido tenha uma chave, mesmo com 0 OS —
        // sem isso a view quebra (Undefined array key) assim que algum status
        // fica temporariamente sem nenhuma ordem.
        $statusPadrao = [
            'aberta' => 0,
            'em_andamento' => 0,
            'aguardando_material' => 0,
            'aguardando_aprovacao' => 0,
            'pronta_retirada' => 0,
            'finalizada' => 0,
            'cancelada' => 0,
        ];

        $statusContados = Ordem::select('status', Ordem::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        return array_merge($statusPadrao, $statusContados);
    }

    protected function getClientesRecemCriados()
    {

        $clientesRecemCriados = Client::orderBy('created_at', 'desc')->limit(3)->get();

        return $clientesRecemCriados;
    }

    public function exibirClientes(): View
    {
        $clientes = Client::paginate(10);
        $clientesAtivos = Client::where('ativo', 1)->count();
        $clientesNovosEsteMes = $this->getclientesNovosEsteMes(); // Obtém o número de clientes novos deste mês

        return view('dashboard.clientes', compact('clientes', 'clientesAtivos', 'clientesNovosEsteMes'));
    }

    protected function getclientesNovosEsteMes()
    {
        $inicioMes = Carbon::now()->startOfMonth();
        $fimMes = Carbon::now()->endOfMonth();

        $clientesNovos = Client::whereBetween('created_at', [$inicioMes, $fimMes])
            ->count(); //

        return $clientesNovos;
    }

    private function getTiposServicosMaisRealizados(int $limite = 4): array
    {

        $tiposServicosContados = ItemServico::query()
            ->select('tipo_servico_id', DB::raw('SUM(quantidade) as total_realizado'))
            ->with('tipoServico')
            ->groupBy('tipo_servico_id')
            ->orderByDesc('total_realizado')

            ->limit($limite)
            ->get();

        if ($tiposServicosContados->isEmpty()) {
            return [];
        }

        $maxRealizado = $tiposServicosContados->max('total_realizado');

        $servicosComPercentual = $tiposServicosContados->map(function ($item) use ($maxRealizado) {

            $percentual = ($maxRealizado > 0) ? ($item->total_realizado / $maxRealizado) * 100 : 0;

            return [
                'nome' => $item->tipoServico->nome ?? 'Não informado',
                'total_realizado' => $item->total_realizado,
                'percentual' => round($percentual),
            ];
        });

        return $servicosComPercentual->all();
    }

    public function exibirOrdensDeServico(): View
    {
        return view('dashboard.ordens_de_servicos');
    }

    public function exibirConfiguracoes(): View
    {
        $tiposServico = TipoServico::orderBy('nome')->get();

        return view('dashboard.configuracoes', compact('tiposServico'));
    }

    public function exibirCadastrarFuncionario(): View
    {
        return view('cadastrar_funcionario');
    }

    public function exibirCadastrarOrdemDeServico(): View
    {
        return view('cadastrar_ordem_de_servico');
    }

    public function exibirCadastrarConfiguracoes(): View
    {
        return view('cadastrar_configuracoes');
    }
}
