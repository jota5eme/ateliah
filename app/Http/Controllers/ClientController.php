<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;

class ClientController extends Controller
{
    public function ExibirCadastrarClientes()
    {
        return view('clientes.cadastrar_clientes');
    }


    public function store(Request $request)
    {
        // Validação dos dados do cliente
        $request->validate([
            'name' => 'required|string|max:255',
            'cpf' => 'required|string|max:14|unique:clients,cpf',
            'email' => 'required|string|email|max:255',
            'telefone' => 'required|string|max:15',
            'endereco' => 'required|string|max:255',
            'cidade' => 'required|string|max:100',
            'estado' => 'required|string|max:100',
            'cep' => 'required|string|max:10',
        ]);

        // Criação do cliente
        $client = new Client();
        $client->name = $request->name;
        $client->cpf = $request->cpf;
        $client->email = $request->email;
        $client->telefone = $request->telefone;
        $client->endereco = $request->endereco;
        $client->cidade = $request->cidade;
        $client->estado = $request->estado;
        $client->cep = $request->cep;
        $client->save();

        return redirect()->route('dashboard.clientes')->with('success', 'Cliente cadastrado com sucesso!');
    }


    public function ativar(Client $cliente)
    {
        $cliente->ativo = true;
        $cliente->save();

        return redirect()->route('clientes.index')->with('success', 'Cliente ativado com sucesso!');
    }




    public function inativar(Client $cliente)
    {
        $cliente->ativo = false;
        $cliente->save();

        return redirect()->route('clientes.index')->with('success', 'Cliente inativado com sucesso!');
    }


    public function edit(Client $cliente)
    {
        return view('clientes.editar_clientes', [
            'cliente' => $cliente
        ]);
    }



    
    public function update(Request $request, Client $cliente)
    {
        // Validação dos dados do cliente
        $request->validate([
            'name' => 'required|string|max:255',
            'cpf' => 'required|string|max:14|unique:clients,cpf,' . $cliente->id,
            'email' => 'required|string|email|max:255',
            'telefone' => 'required|string|max:15',
            'endereco' => 'required|string|max:255',
            'cidade' => 'required|string|max:100',
            'estado' => 'required|string|max:100',
            'cep' => 'required|string|max:10',
        ]);

        // Atualização do cliente
        $cliente->name = $request->name;
        $cliente->cpf = $request->cpf;
        $cliente->email = $request->email;
        $cliente->telefone = $request->telefone;
        $cliente->endereco = $request->endereco;
        $cliente->cidade = $request->cidade;
        $cliente->estado = $request->estado;
        $cliente->cep = $request->cep;
        $cliente->observacoes = $request->observacoes; // Se houver campo de observações
        $cliente->ativo = $request->has('ativo') ? true : false; // Verifica se o checkbox 'ativo' está marcado
        $cliente->save();

        return redirect()->route('dashboard.clientes')->with('success', 'Cliente atualizado com sucesso!');
    }

    

    public function excluirCliente(Client $cliente)
    {
        return view('clientes.excluir_clientes', [
            'cliente' => $cliente
        ]);
    }

    public function destroy(Client $cliente)
    {
        $cliente->delete();

        return redirect()->route('dashboard.clientes')
            ->with('success', 'Cliente excluído com sucesso!');
    }



    
}
