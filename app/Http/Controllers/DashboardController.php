<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\Ordem;
use App\Http\Controllers\Controller;
use App\Models\ItemServico;



class DashboardController extends Controller
{
    public function index(): View
    {


        $statusTotal = $this->getStatusTotal();
        $percentualServicos = $this->getTiposServicosMaisRealizados();
        $grupoStatus = $statusTotal;
        $ordensRecentes = $this->getOrdemRecentes(); 
        $clientesRecemCriados = $this->getClientesRecemCriados(); 
        return view('dashboard.index', compact('clientesRecemCriados', 'ordensRecentes','grupoStatus', 'percentualServicos'));
    }






    protected function getOrdemRecentes()
    {
        $ordensRecentes = Ordem::orderBy('created_at', 'desc')->limit(3)->get();
        return $ordensRecentes;
    }



    
    protected function getStatusTotal()
    {
        $statusTotal = Ordem::select('status', Ordem::raw('count(*) as total'))
            ->groupBy('status')
            ->get()
            ->pluck('total', 'status')
            ->toArray();

        return $statusTotal;
    }


    protected function getClientesRecemCriados(){


            
        $clientesRecemCriados = Client::orderBy('created_at', 'desc')->limit(3)->get();
        return $clientesRecemCriados;
    }


    public function exibirClientes(): View
    {
        $clientes = Client::paginate(10); 
        $clientesAtivos = Client::where('ativo', 1)->count();
        $clientesNovosEsteMes = $this->getclientesNovosEsteMes(); // Obtém o número de clientes novos deste mês
        
        
        return view('dashboard.clientes', compact('clientes', 'clientesAtivos','clientesNovosEsteMes', ));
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
            ->select('tipo_servico', DB::raw('SUM(quantidade) as total_realizado')) 
           
            ->groupBy('tipo_servico')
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
                'nome' => $item->tipo_servico, 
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
        return view('dashboard.configuracoes');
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
