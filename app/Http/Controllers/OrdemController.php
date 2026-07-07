<?php
namespace App\Http\Controllers;
use Illuminate\Validation\Rule;
use App\Models\Ordem;
use App\Models\Client;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;







class OrdemController extends Controller
{

    public function index(Request $request)
    {


        $statusColunas = [
            'aberta' => ['titulo' => 'Abertas', 'cor_borda' => '#3B82F6', 'cor_fundo_count' => 'bg-blue-500', 'icone' => 'fas fa-folder-open'],
            'em_andamento' => ['titulo' => 'Em Andamento', 'cor_borda' => '#F59E0B', 'cor_fundo_count' => 'bg-amber-500', 'icone' => 'fas fa-tasks'],
            'aguardando_material' => ['titulo' => 'Aguard. Material', 'cor_borda' => '#D97706', 'cor_fundo_count' => 'bg-yellow-600', 'icone' => 'fas fa-box-open'],

            'pronta_retirada' => ['titulo' => 'Pronta Retirada', 'cor_borda' => '#10B981', 'cor_fundo_count' => 'bg-emerald-500', 'icone' => 'fas fa-check-circle'],
            'finalizada' => ['titulo' => 'Finalizadas', 'cor_borda' => '#6B7280', 'cor_fundo_count' => 'bg-gray-500', 'icone' => 'fas fa-archive'],

        ];

        $queryOrdens = Ordem::with(['client', 'funcionario', 'itenservicos'])
            ->orderBy('data_entrega_prevista', 'asc')
            ->orderBy('id', 'asc');

        // Filtro de Busca
        if ($request->filled('busca')) {
            $busca = $request->input('busca');
            $queryOrdens->where(function ($q) use ($busca) {
                $q->where('numero_os', 'LIKE', "%{$busca}%")
                    ->orWhereHas('client', function ($queryClient) use ($busca) {
                        $queryClient->where('name', 'LIKE', "%{$busca}%")
                            // Adicionar outros campos do cliente para busca
                            ->orWhere('email', 'LIKE', "%{$busca}%");
                    })
                    ->orWhereHas('funcionario', function ($queryFunc) use ($busca) {
                        $queryFunc->where('name', 'LIKE', "%{$busca}%");
                    });
            });
        }

        // Filtro por Responsável
        if ($request->filled('responsavel_id')) {
            $queryOrdens->where('funcionario_id', $request->input('responsavel_id'));
        }

        $ordensBrutas = $queryOrdens->get();

        // Agrupar ordens por status
        $ordensPorStatus = [];
        foreach ($statusColunas as $statusKey => $config) {
            $ordensPorStatus[$statusKey] = $ordensBrutas->filter(function ($ordem) use ($statusKey) {
                return $ordem->status === $statusKey;
            });
        }

        // Funcionários para o filtro
        $funcionarios = User::where('nivel_acesso', '!=', 'cliente') // Ou sua lógica para buscar funcionários
            ->orderBy('name')
            ->get();

        return view('ordens_servicos.index', compact('statusColunas', 'ordensPorStatus', 'funcionarios'));
    }



    private function getStatusKeys()
    {
        return [
            'aberta',
            'em_andamento',
            'aguardando_material',
            'pronta_retirada',
            'finalizada',
        ];
    }



    public function cadastrarOrdem()
    {
        $clientes = Client::orderBy('name')->get();
        $funcionarios = User::where('nivel_acesso', '!=', 'cliente')->get();

        return view('ordens_servicos.cadastrar_ordem', compact('clientes', 'funcionarios'));
    }

  
   
  


    public function store(Request $request)

    {

        ///dd($request->all());

        $validateData = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'data_abertura' => 'required|date',
            'data_entrega_prevista' => 'required|date',
            'valor_total' => 'required|numeric|min:0',
            'sinal_adiantamento' => 'nullable|numeric|min:0',
            'forma_pagamento' => 'required',
            'itens' => 'required|array|min:1',
            'itens.*.descricao' => 'required|string',
            'itens.*.tipo_servico' => 'required',
            'itens.*.quantidade' => 'required|integer|min:1',
            'itens.*.valor_unitario' => 'required|numeric|min:0',


        ]);


        try {
            DB::beginTransaction();

            // Cria a ordem
            $ordem = new Ordem();
            $ordem->numero_os = $ordem->gerarNumeroOS();
            $ordem->client_id = $request->client_id;
            $ordem->funcionario_id = Auth::id();
            $ordem->data_abertura = $request->data_abertura;
            $ordem->data_entrega_prevista = $request->data_entrega_prevista;
            $ordem->status = $request->status ?? 'aberta'; 
            $ordem->valor_total = $request->valor_total;
            $ordem->sinal_adiantamento = $request->sinal_adiantamento;
            $ordem->valor_restante = $request->valor_total - ($request->sinal_adiantamento ?? 0);
            $ordem->forma_pagamento = $request->forma_pagamento;
            $ordem->observacoes = $request->observacoes ?? null;

            $ordem->save();

            // Cria os itens
            foreach ($request->itens as $item) {
                $ordem->itenservicos()->create([
                    'descricao' => $item['descricao'],
                    'tipo_servico' => $item['tipo_servico'],
                    'quantidade' => $item['quantidade'],
                    'valor_unitario' => $item['valor_unitario'],
                    'medidas' => $item['medidas'] ?? null

                ]);
            }

            DB::commit();

            return redirect()
                ->route('ordens_servicos.index', $ordem)
                ->with('success', 'Ordem de serviço criada com sucesso!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->with('error', 'Erro ao criar ordem de serviço: ' . $e->getMessage());
        }
    }

    /**
     * Mostra uma ordem específica
     */
    public function Ordemshow(Ordem $ordem)
    {
        $ordem->load(['client', 'itenservicos']);
        return view('ordens_servicos.show', compact('ordem'));
    }

    /**
     * Atualiza o status de uma ordem
     */
    public function updateStatus(Request $request, Ordem $ordem)
    {
        $request->validate([
            'status' => 'required|in:aberta,em_andamento,aguardando_material,aguardando_aprovacao,pronta_retirada,finalizada,cancelada'
        ]);

        $ordem->status = $request->status;
        $ordem->save();

        return back()->with('success', 'Status atualizado com sucesso!');
    }


    /**
     * Exclui uma ordem de serviço
     */
    public function destroy(Ordem $ordem)
    {
        try {
            DB::beginTransaction();


            $ordem->itenservicos()->delete();


            $ordem->delete();

            DB::commit();

            return redirect()->route('ordens.index')->with('success', 'Ordem de serviço excluída com sucesso!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erro ao excluir ordem de serviço: ' . $e->getMessage());
        }
    }

        public function editar(Ordem $ordem)    
        {

            $clientes = Client::orderBy('name')->get(); 
        $funcionarios = User::orderBy('name')->get(); 

        
        return view('ordens_servicos.editar_ordem', [ 
            'ordem' => $ordem,
            'clientes' => $clientes,         
            'funcionarios' => $funcionarios
        ]);
        }


    public function update(Request $request, Ordem $ordem) 
    {
        
        $validateData = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'data_abertura' => 'required|date', 
            'data_entrega_prevista' => 'required|date|after_or_equal:data_abertura',
            'status' => 'required|in:aberta,em_andamento,aguardando_material,aguardando_aprovacao,pronta_retirada,finalizada,cancelada', 
            'funcionario_id' => 'required|exists:users,id', 
            'valor_total' => 'required|numeric|min:0',
            'sinal_adiantamento' => 'nullable|numeric|min:0',
            'forma_pagamento' => 'nullable|string', 
            'observacoes' => 'nullable|string',
            'itens' => 'required|array|min:1',
            'itens.*.descricao' => 'required|string',
            'itens.*.tipo_servico' => 'nullable|string', 
            'itens.*.quantidade' => 'required|integer|min:1',
            'itens.*.valor_unitario' => 'required|numeric|min:0',
            'itens.*.medidas' => 'nullable|string',
            'itens.*.id' => 'nullable|exists:itemservicos,id', 
        ]);

        try {
            DB::beginTransaction();

            
            $ordem->client_id = $request->client_id;
            $ordem->data_abertura = $request->data_abertura; 
            $ordem->data_entrega_prevista = $request->data_entrega_prevista;
            $ordem->status = $request->status; 
            $ordem->funcionario_id = $request->funcionario_id;
            $ordem->valor_total = $request->valor_total;
            $ordem->sinal_adiantamento = $request->sinal_adiantamento;
            $ordem->valor_restante = $request->valor_total - ($request->sinal_adiantamento ?? 0);
            $ordem->forma_pagamento = $request->sinal_adiantamento > 0 ? $request->forma_pagamento : null;
            $ordem->observacoes = $request->observacoes;
            
            $ordem->save();

           
            $itensRecebidosIds = [];
            foreach ($request->itens as $itemData) {
                if (isset($itemData['id']) && $itemData['id']) {
                    // Atualizar item existente
                    $item = $ordem->itenservicos()->find($itemData['id']);
                    if ($item) {
                        $item->update([
                            'descricao' => $itemData['descricao'],
                            'tipo_servico' => $itemData['tipo_servico'],
                            'quantidade' => $itemData['quantidade'],
                            'valor_unitario' => $itemData['valor_unitario'],
                            'medidas' => $itemData['medidas'] ?? null,
                        ]);
                        $itensRecebidosIds[] = $item->id;
                    }
                } else {
                    // Criar novo item
                    $novoItem = $ordem->itenservicos()->create([
                        'descricao' => $itemData['descricao'],
                        'tipo_servico' => $itemData['tipo_servico'],
                        'quantidade' => $itemData['quantidade'],
                        'valor_unitario' => $itemData['valor_unitario'],
                        'medidas' => $itemData['medidas'] ?? null,
                    ]);
                    $itensRecebidosIds[] = $novoItem->id;
                }
            }

            
            $ordem->itenservicos()->whereNotIn('id', $itensRecebidosIds)->delete();


            DB::commit();

            return redirect()
                ->route('ordens_servicos.index') 
                ->with('success', 'Ordem de serviço atualizada com sucesso!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput() 
                ->with('error', 'Erro ao atualizar ordem de serviço: ' . $e->getMessage());
        }
    }





    public function quadroKanban(Request $request) // Método para a página do Kanban
    {

        $statusColunas = [
            'aberta' => ['titulo' => 'Abertas', 'cor_borda' => '#3B82F6', 'cor_fundo_count' => 'bg-blue-500', 'icone' => 'fas fa-folder-open'],
            'em_andamento' => ['titulo' => 'Em Andamento', 'cor_borda' => '#F59E0B', 'cor_fundo_count' => 'bg-amber-500', 'icone' => 'fas fa-tasks'],
            'aguardando_material' => ['titulo' => 'Aguard. Material', 'cor_borda' => '#D97706', 'cor_fundo_count' => 'bg-yellow-600', 'icone' => 'fas fa-box-open'],
            'pronta_retirada' => ['titulo' => 'Pronta Retirada', 'cor_borda' => '#10B981', 'cor_fundo_count' => 'bg-emerald-500', 'icone' => 'fas fa-check-circle'],
            'finalizada' => ['titulo' => 'Finalizadas', 'cor_borda' => '#6B7280', 'cor_fundo_count' => 'bg-gray-500', 'icone' => 'fas fa-archive'],
            // Adicione um exemplo
        ];


        $queryOrdens = Ordem::with(['client', 'funcionario', 'itenservicos']) // Eager load para performance
            // ->whereNotIn('status', ['finalizada', 'cancelada']) // Opcional: não mostrar finalizadas/canceladas por padrão no Kanban ativo
            ->orderBy('data_entrega_prevista', 'asc') // Ou 'created_at', 'prioridade', etc.
            ->orderBy('id', 'asc');




        if ($request->filled('busca')) {
            $busca = $request->input('busca');
            $queryOrdens->where(function ($q) use ($busca) {
                $q->where('numero_os', 'LIKE', "%{$busca}%")
                    ->orWhereHas('client', function ($queryClient) use ($busca) {
                        $queryClient->where('name', 'LIKE', "%{$busca}%")
                            ->orWhere('email', 'LIKE', "%{$busca}%") // Adicione outros campos do cliente se desejar
                            ->orWhere('documento', 'LIKE', "%{$busca}%"); // CPF/CNPJ
                    })
                    ->orWhereHas('funcionario', function ($queryFunc) use ($busca) {
                        $queryFunc->where('name', 'LIKE', "%{$busca}%");
                    });
            });
        }



        if ($request->filled('responsavel_id')) {
            $queryOrdens->where('funcionario_id', $request->input('responsavel_id'));
        }



        $ordensBrutas = $queryOrdens->get();


        $ordensPorStatus = [];
        foreach ($statusColunas as $statusKey => $config) {
            $ordensPorStatus[$statusKey] = $ordensBrutas->filter(function ($ordem) use ($statusKey) {
                return $ordem->status === $statusKey;
            });
        }


        $funcionarios = User::where('nivel_acesso', '!=', 'cliente')
            ->orderBy('name')
            ->get();


        return view('ordens_servicos.index', compact('statusColunas', 'ordensPorStatus', 'funcionarios'));
    }



    public function updateOrdemStatus(Request $request, Ordem $ordem)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                'string',
                
                Rule::in(['finalizada', 'cancelada', /* outros status se houver mais botões */]),
            ],
        ]);

        $novoStatus = $validated['status'];
        $statusAntigo = $ordem->status;

        // Lógica para evitar atualizações desnecessárias ou inválidas
        if ($statusAntigo === $novoStatus) {
            return back()->with('info', 'A Ordem de Serviço já está com o status "' . ucfirst($novoStatus) . '".');
        }

        
        if ($statusAntigo === 'finalizada' && $novoStatus === 'cancelada') {
            return back()->with('error', 'Não é possível cancelar uma OS já finalizada diretamente por esta ação.');
        }
        if ($statusAntigo === 'cancelada' && $novoStatus === 'finalizada') {
             return back()->with('error', 'Não é possível finalizar uma OS já cancelada diretamente por esta ação.');
        }
        if  ($statusAntigo === 'pronta_retirada' && $novoStatus === 'finalizada') {
            
            
        }


        $ordem->status = $novoStatus;


        

        // Lógica específica para quando uma OS é finalizada
        if ($novoStatus === 'finalizada') {
            if (is_null($ordem->data_finalizacao)) { 
                $ordem->data_finalizacao = now();
            }
           
        } elseif ($novoStatus === 'cancelada') {
            
        }
        


        try {
            $ordem->save();
           
            return back()->with('success', 'Status da Ordem de Serviço #' . $ordem->numero_os . ' atualizado para "' . ucfirst($novoStatus) . '" com sucesso!');
        } catch (\Exception $e) {
            // Log::error("Erro ao atualizar status da OS #{$ordem->numero_os}: " . $e->getMessage());
            return back()->with('error', 'Ocorreu um erro ao tentar atualizar o status da Ordem de Serviço.');
        }
    }
}
