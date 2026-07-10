<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Trabalho;
use Illuminate\Http\Request;

class BuscaController extends Controller
{
    /**
     * Busca global do header (ícone de lupa) — cobre Clientes e Trabalhos,
     * que são o que o usuário mais precisa achar rápido sem navegar pelas
     * listagens. Funcionários e Peças/Serviços ficam de fora de propósito:
     * uso raro isolado do contexto do trabalho/cliente.
     */
    public function index(Request $request)
    {
        $termo = trim((string) $request->query('q', ''));

        if (mb_strlen($termo) < 2) {
            return response()->json(['clientes' => [], 'trabalhos' => []]);
        }

        $clientes = Client::query()
            ->where(function ($query) use ($termo) {
                $query->where('name', 'LIKE', "%{$termo}%")
                    ->orWhere('telefone', 'LIKE', "%{$termo}%")
                    ->orWhere('cpf', 'LIKE', "%{$termo}%");
            })
            ->orderBy('name')
            ->limit(5)
            ->get(['id', 'name', 'telefone'])
            ->map(fn (Client $client) => [
                'titulo' => $client->name,
                'subtitulo' => $client->telefone,
                'url' => route('clientes.show', $client->id),
            ]);

        $trabalhos = Trabalho::query()
            ->with('client')
            ->where(function ($query) use ($termo) {
                $query->where('numero_trabalho', 'LIKE', "%{$termo}%")
                    ->orWhereHas('client', fn ($q) => $q->where('name', 'LIKE', "%{$termo}%"));
            })
            ->orderByDesc('created_at')
            ->limit(5)
            ->get()
            ->map(fn (Trabalho $trabalho) => [
                'titulo' => '#'.$trabalho->numero_trabalho,
                'subtitulo' => $trabalho->client->name ?? 'Cliente não informado',
                'url' => route('trabalhos.show', $trabalho->id),
            ]);

        return response()->json(['clientes' => $clientes, 'trabalhos' => $trabalhos]);
    }
}
