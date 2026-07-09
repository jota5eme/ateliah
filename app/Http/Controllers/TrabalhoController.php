<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTrabalhoRequest;
use App\Http\Requests\UpdateTrabalhoRequest;
use App\Models\Client;
use App\Models\TipoServico;
use App\Models\Trabalho;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TrabalhoController extends Controller
{
    /**
     * Quantos dias a coluna "Entregues" do Kanban mostra. Sem esse corte, o
     * board carrega e renderiza todo trabalho já entregue desde o início do
     * ateliê — nenhuma ferramenta de Kanban de verdade deixa a coluna
     * "Concluído" crescer pra sempre no board ativo. Trabalhos entregues há
     * mais tempo continuam intactos no banco, só saem do quadro.
     */
    private const DIAS_HISTORICO_ENTREGUES = 60;

    public function index(Request $request)
    {
        $statusColunas = [
            'recebido' => ['titulo' => 'Recebidos', 'cor_borda' => '#3B82F6', 'cor_fundo_count' => 'bg-blue-500', 'icone' => 'fas fa-inbox'],
            'em_producao' => ['titulo' => 'Em Produção', 'cor_borda' => '#F59E0B', 'cor_fundo_count' => 'bg-amber-500', 'icone' => 'fas fa-scissors'],
            'pronto' => ['titulo' => 'Prontos', 'cor_borda' => '#10B981', 'cor_fundo_count' => 'bg-emerald-500', 'icone' => 'fas fa-check-circle'],
            'entregue' => ['titulo' => 'Entregues', 'cor_borda' => '#6B7280', 'cor_fundo_count' => 'bg-gray-500', 'icone' => 'fas fa-handshake'],
        ];

        $queryTrabalhos = Trabalho::with(['client', 'funcionario', 'pecas'])
            ->whereIn('status', array_keys($statusColunas))
            ->where(function ($query) {
                $query->where('status', '!=', 'entregue')
                    ->orWhere('data_finalizacao', '>=', now()->subDays(self::DIAS_HISTORICO_ENTREGUES));
            })
            ->orderBy('data_entrega_prevista', 'asc')
            ->orderBy('id', 'asc');

        if ($request->filled('busca')) {
            $busca = $request->input('busca');
            $queryTrabalhos->where(function ($q) use ($busca) {
                $q->where('numero_trabalho', 'LIKE', "%{$busca}%")
                    ->orWhereHas('client', function ($queryClient) use ($busca) {
                        $queryClient->where('name', 'LIKE', "%{$busca}%")
                            ->orWhere('email', 'LIKE', "%{$busca}%");
                    })
                    ->orWhereHas('funcionario', function ($queryFunc) use ($busca) {
                        $queryFunc->where('name', 'LIKE', "%{$busca}%");
                    });
            });
        }

        if ($request->filled('responsavel_id')) {
            $queryTrabalhos->where('funcionario_id', $request->input('responsavel_id'));
        }

        $trabalhosBrutos = $queryTrabalhos->get();

        $trabalhosPorStatus = [];
        foreach ($statusColunas as $statusKey => $config) {
            $trabalhosPorStatus[$statusKey] = $trabalhosBrutos->filter(function ($trabalho) use ($statusKey) {
                return $trabalho->status === $statusKey;
            });
        }

        $funcionarios = User::where('nivel_acesso', '!=', 'cliente')
            ->orderBy('name')
            ->get();

        return view('trabalhos.index', compact('statusColunas', 'trabalhosPorStatus', 'funcionarios'));
    }

    public function cadastrarTrabalho()
    {
        $clientes = Client::orderBy('created_at', 'desc')->get();
        $tiposServico = TipoServico::where('ativo', true)->orderBy('nome')->get();

        return view('trabalhos.cadastrar_trabalho', compact('clientes', 'tiposServico'));
    }

    public function store(StoreTrabalhoRequest $request)
    {
        try {
            DB::beginTransaction();

            $trabalho = new Trabalho;
            $trabalho->numero_trabalho = $trabalho->gerarNumeroTrabalho();
            $trabalho->client_id = $request->client_id;
            $trabalho->funcionario_id = Auth::id();
            $trabalho->data_abertura = $request->data_abertura;
            $trabalho->data_entrega_prevista = $request->data_entrega_prevista;
            $trabalho->data_prova = $request->data_prova;
            $trabalho->status = 'recebido';
            $trabalho->sinal_adiantamento = $request->sinal_adiantamento;
            $trabalho->forma_pagamento = $request->forma_pagamento;
            $trabalho->observacoes = $request->observacoes;
            $trabalho->valor_total = 0;
            $trabalho->valor_restante = 0;
            $trabalho->save();

            $this->sincronizarPecas($trabalho, $request->input('pecas', []), $request->file('pecas', []));

            $valorTotal = $trabalho->calcularValorTotal();
            $trabalho->valor_total = $valorTotal;
            $trabalho->valor_restante = $valorTotal - ($request->sinal_adiantamento ?? 0);
            $trabalho->save();

            DB::commit();

            return redirect()
                ->route('trabalhos.index')
                ->with('success', 'Trabalho criado com sucesso!');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', 'Erro ao criar trabalho: '.$e->getMessage());
        }
    }

    public function show(Trabalho $trabalho)
    {
        $trabalho->load(['client', 'funcionario', 'pecas.servicos.tipoServico', 'pecas.fotos', 'pagamentos']);

        return view('trabalhos.show', compact('trabalho'));
    }

    public function gerarPdf(Trabalho $trabalho)
    {
        $trabalho->load(['client', 'funcionario', 'pecas.servicos.tipoServico', 'pagamentos']);

        return Pdf::loadView('trabalhos.pdf', compact('trabalho'))
            ->stream("Trabalho-{$trabalho->numero_trabalho}.pdf");
    }

    public function destroy(Trabalho $trabalho)
    {
        try {
            DB::beginTransaction();

            foreach ($trabalho->pecas as $peca) {
                $peca->servicos()->delete();
            }
            $trabalho->pecas()->delete();

            $trabalho->delete();

            DB::commit();

            return redirect()->route('trabalhos.index')->with('success', 'Trabalho excluído com sucesso!');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Erro ao excluir trabalho: '.$e->getMessage());
        }
    }

    public function editar(Trabalho $trabalho)
    {
        if (in_array($trabalho->status, ['entregue', 'cancelada'])) {
            return redirect()
                ->route('trabalhos.index')
                ->with('error', 'Não é possível editar um Trabalho já entregue ou cancelado.');
        }

        $trabalho->load(['pecas.servicos', 'pecas.fotos']);

        $clientes = Client::orderBy('name')->get();
        $funcionarios = User::orderBy('name')->get();

        // Inclui tipos inativos que já estejam em uso neste trabalho, senão o
        // valor selecionado desaparece do select ao editar um trabalho antigo.
        $tipoServicoIdsUsados = $trabalho->pecas->flatMap->servicos->pluck('tipo_servico_id');
        $tiposServico = TipoServico::where('ativo', true)
            ->orWhereIn('id', $tipoServicoIdsUsados)
            ->orderBy('nome')
            ->get();

        return view('trabalhos.editar_trabalho', [
            'trabalho' => $trabalho,
            'clientes' => $clientes,
            'funcionarios' => $funcionarios,
            'tiposServico' => $tiposServico,
        ]);
    }

    public function update(UpdateTrabalhoRequest $request, Trabalho $trabalho)
    {
        if (in_array($trabalho->status, ['entregue', 'cancelada'])) {
            return redirect()
                ->route('trabalhos.index')
                ->with('error', 'Não é possível editar um Trabalho já entregue ou cancelado.');
        }

        try {
            DB::beginTransaction();

            $trabalho->client_id = $request->client_id;
            $trabalho->data_abertura = $request->data_abertura;
            $trabalho->data_entrega_prevista = $request->data_entrega_prevista;
            $trabalho->data_prova = $request->data_prova;
            $trabalho->status = $request->status;
            $trabalho->funcionario_id = $request->funcionario_id;
            $trabalho->sinal_adiantamento = $request->sinal_adiantamento;
            $trabalho->forma_pagamento = $request->sinal_adiantamento > 0 ? $request->forma_pagamento : null;
            $trabalho->observacoes = $request->observacoes;

            $this->sincronizarPecas($trabalho, $request->input('pecas', []), $request->file('pecas', []));

            $valorTotal = $trabalho->calcularValorTotal();
            $trabalho->valor_total = $valorTotal;
            $trabalho->valor_restante = $valorTotal - ($request->sinal_adiantamento ?? 0) - $trabalho->pagamentos()->sum('valor');

            $trabalho->save();

            DB::commit();

            return redirect()
                ->route('trabalhos.index')
                ->with('success', 'Trabalho atualizado com sucesso!');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', 'Erro ao atualizar trabalho: '.$e->getMessage());
        }
    }

    /**
     * Cria/atualiza/remove peças (e seus serviços e fotos) de um trabalho a
     * partir do payload do formulário — mesmo padrão de diff por id que já
     * existia pra itens de OS, só que um nível mais fundo (peça -> serviço).
     */
    private function sincronizarPecas(Trabalho $trabalho, array $pecasInput, array $pecasFotos): void
    {
        $pecasRecebidasIds = [];

        foreach ($pecasInput as $index => $pecaData) {
            $peca = ! empty($pecaData['id']) ? $trabalho->pecas()->find($pecaData['id']) : null;

            $atributosPeca = [
                'tipo_peca' => $pecaData['tipo_peca'],
                'descricao_outro_peca' => $pecaData['descricao_outro_peca'] ?? null,
                'observacoes' => $pecaData['observacoes'] ?? null,
            ];

            if ($peca) {
                $peca->update($atributosPeca);
            } else {
                $peca = $trabalho->pecas()->create($atributosPeca);
            }

            $pecasRecebidasIds[] = $peca->id;

            $servicosRecebidosIds = [];
            foreach ($pecaData['servicos'] ?? [] as $servicoData) {
                $servico = ! empty($servicoData['id']) ? $peca->servicos()->find($servicoData['id']) : null;

                $atributosServico = [
                    'tipo_servico_id' => $servicoData['tipo_servico_id'] ?? null,
                    'valor' => $servicoData['valor'],
                    'medidas' => $servicoData['medidas'] ?? null,
                ];

                if ($servico) {
                    $servico->update($atributosServico);
                } else {
                    $servico = $peca->servicos()->create($atributosServico);
                }

                $servicosRecebidosIds[] = $servico->id;
            }

            $peca->servicos()->whereNotIn('id', $servicosRecebidosIds)->delete();

            $novasFotos = $pecasFotos[$index]['fotos'] ?? [];
            foreach ($novasFotos as $foto) {
                if ($foto instanceof UploadedFile) {
                    $path = $foto->store('pecas', 'public');
                    $peca->fotos()->create(['path' => $path]);
                }
            }
        }

        $pecasParaRemover = $trabalho->pecas()->whereNotIn('id', $pecasRecebidasIds)->get();
        foreach ($pecasParaRemover as $peca) {
            $peca->servicos()->delete();
            $peca->delete();
        }
    }

    public function updateTrabalhoStatus(Request $request, Trabalho $trabalho)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                'string',
                Rule::in(['recebido', 'em_producao', 'pronto', 'entregue', 'cancelada']),
            ],
        ]);

        $novoStatus = $validated['status'];
        $statusAntigo = $trabalho->status;

        if ($statusAntigo === $novoStatus) {
            $mensagem = 'O Trabalho já está com o status "'.ucwords(str_replace('_', ' ', $novoStatus)).'".';

            return $request->wantsJson()
                ? response()->json(['message' => $mensagem], 200)
                : back()->with('info', $mensagem);
        }

        if (in_array($statusAntigo, ['entregue', 'cancelada'])) {
            $mensagem = 'Não é possível alterar o status de um Trabalho já entregue ou cancelado.';

            return $request->wantsJson()
                ? response()->json(['message' => $mensagem], 422)
                : back()->with('error', $mensagem);
        }
        $trabalho->status = $novoStatus;

        if ($novoStatus === 'em_producao') {
            if (is_null($trabalho->data_producao_iniciada)) {
                $trabalho->data_producao_iniciada = now();
            }
        } elseif ($novoStatus === 'entregue') {
            if (is_null($trabalho->data_finalizacao)) {
                $trabalho->data_finalizacao = now();
            }
        } elseif ($novoStatus === 'cancelada') {
            if (is_null($trabalho->data_cancelamento)) {
                $trabalho->data_cancelamento = now();
            }
        }

        try {
            $trabalho->save();

            $mensagem = 'Status do Trabalho #'.$trabalho->numero_trabalho.' atualizado para "'.ucwords(str_replace('_', ' ', $novoStatus)).'" com sucesso!';

            return $request->wantsJson()
                ? response()->json(['message' => $mensagem, 'status' => $novoStatus], 200)
                : back()->with('success', $mensagem);
        } catch (\Exception $e) {
            $mensagem = 'Ocorreu um erro ao tentar atualizar o status do Trabalho.';

            return $request->wantsJson()
                ? response()->json(['message' => $mensagem], 500)
                : back()->with('error', $mensagem);
        }
    }

    /**
     * Reabre um Trabalho entregue ou cancelado — ação restrita a
     * administrador (ver TrabalhoPolicy::reabrir). Volta um passo no fluxo
     * em vez de reiniciar do zero: entregue -> pronto, cancelada -> recebido.
     */
    public function reabrir(Trabalho $trabalho)
    {
        if (! in_array($trabalho->status, ['entregue', 'cancelada'])) {
            return back()->with('error', 'Este Trabalho não está entregue nem cancelado.');
        }

        if ($trabalho->status === 'entregue') {
            $trabalho->status = 'pronto';
            $trabalho->data_finalizacao = null;
        } else {
            $trabalho->status = 'recebido';
            $trabalho->data_cancelamento = null;
        }

        $trabalho->save();

        return back()->with('success', 'Trabalho #'.$trabalho->numero_trabalho.' reaberto com sucesso!');
    }
}
