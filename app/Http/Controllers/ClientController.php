<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClientRequest;
use App\Http\Requests\UpdateClientRequest;
use App\Models\Client;

class ClientController extends Controller
{
    public function ExibirCadastrarClientes()
    {
        return view('clientes.cadastrar_clientes');
    }

    public function store(StoreClientRequest $request)
    {
        // Criação do cliente
        $client = new Client;
        $client->name = $request->name;
        $client->cpf = $request->cpf;
        $client->email = $request->email;
        $client->telefone = $request->telefone;
        $client->endereco = $request->endereco;
        $client->numero = $request->numero;
        $client->complemento = $request->complemento;
        $client->bairro = $request->bairro;
        $client->cidade = $request->cidade;
        $client->estado = $request->estado;
        $client->cep = $request->cep;
        $client->save();

        return redirect()->route('dashboard.clientes')->with('success', 'Cliente cadastrado com sucesso!');
    }

    public function show(Client $cliente)
    {
        $cliente->load(['trabalhos' => function ($query) {
            $query->orderBy('data_abertura', 'desc');
        }, 'medidas']);

        return view('clientes.detalhes', compact('cliente'));
    }

    public function ativar(Client $cliente)
    {
        $cliente->ativo = true;
        $cliente->save();

        return redirect()->route('dashboard.clientes')->with('success', 'Cliente ativado com sucesso!');
    }

    public function inativar(Client $cliente)
    {
        $cliente->ativo = false;
        $cliente->save();

        return redirect()->route('dashboard.clientes')->with('success', 'Cliente inativado com sucesso!');
    }

    public function edit(Client $cliente)
    {
        return view('clientes.editar_clientes', [
            'cliente' => $cliente,
        ]);
    }

    public function update(UpdateClientRequest $request, Client $cliente)
    {
        // Atualização do cliente
        $cliente->name = $request->name;
        $cliente->cpf = $request->cpf;
        $cliente->email = $request->email;
        $cliente->telefone = $request->telefone;
        $cliente->endereco = $request->endereco;
        $cliente->numero = $request->numero;
        $cliente->complemento = $request->complemento;
        $cliente->bairro = $request->bairro;
        $cliente->cidade = $request->cidade;
        $cliente->estado = $request->estado;
        $cliente->cep = $request->cep;
        $cliente->observacoes = $request->observacoes; // Se houver campo de observações
        $cliente->ativo = $request->has('ativo') ? true : false; // Verifica se o checkbox 'ativo' está marcado
        $cliente->save();

        return redirect()->route('dashboard.clientes')->with('success', 'Cliente atualizado com sucesso!');
    }

    public function destroy(Client $cliente)
    {
        $cliente->delete();

        return redirect()->route('dashboard.clientes')
            ->with('success', 'Cliente excluído com sucesso!');
    }
}
