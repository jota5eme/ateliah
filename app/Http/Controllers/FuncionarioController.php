<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFuncionarioRequest;
use App\Http\Requests\UpdateFuncionarioRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class FuncionarioController extends Controller
{
    public function exibirFuncionarios(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $searchTerm = $request->input('search'); // Pega o valor do input 'search'

            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'LIKE', "%{$searchTerm}%")
                    ->orWhere('email', 'LIKE', "%{$searchTerm}%")
                    ->orWhere('cpf', 'LIKE', "%{$searchTerm}%")
                    ->orWhere('usuario', 'LIKE', "%{$searchTerm}%"); // Adicione mais campos se desejar
            });
        }

        $funcionarios = $query->paginate(10);

        return view('funcionarios.index', compact('funcionarios'));
    }

    public function FuncionariosExibirCadastrar()
    {
        return view('funcionarios.cadastrar_funcionarios');
    }

    public function store(StoreFuncionarioRequest $request)
    {
        $funcionario = new User;
        $funcionario->name = $request->name;
        $funcionario->usuario = $request->usuario;
        $funcionario->email = $request->email;
        $funcionario->password = Hash::make($request->password);
        $funcionario->cpf = $request->cpf;
        $funcionario->nivel_acesso = $request->nivel_acesso;
        $funcionario->data_nascimento = $request->data_nascimento;
        $funcionario->genero = $request->genero;
        $funcionario->telefone = $request->telefone;
        $funcionario->endereco = $request->endereco;
        $funcionario->cidade = $request->cidade;
        $funcionario->estado = $request->estado;
        $funcionario->cep = $request->cep;
        $funcionario->cargo = $request->cargo;
        $funcionario->departamento = $request->departamento;
        $funcionario->data_admissao = $request->data_admissao;
        $funcionario->salario = $request->salario;
        $funcionario->photo = $request->file('photo') ? $request->file('photo')->store('photos', 'public') : null;
        $funcionario->save();

        try {
            $saveResult = $funcionario->save();
            if (! $saveResult) {
                Log::error('Falha ao salvar o funcionário, save() retornou false.', ['funcionario_data' => $funcionario->toArray()]);
                // Você pode querer adicionar uma mensagem de erro aqui e redirecionar
            }
        } catch (\Exception $e) {
            Log::error('Exceção ao salvar funcionário: '.$e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'funcionario_data' => $funcionario->toArray(),
            ]);

            // Adicione uma mensagem de erro e redirecione
            return back()->with('error', 'Erro ao salvar: '.$e->getMessage())->withInput();
        }

        // O redirect não será alcançado se dd() estiver ativo
        return redirect()->route('funcionarios.index')->with('success', 'Funcionário cadastrado com sucesso!')->with('user', $funcionario);
    }

    public function show(User $funcionario) // Route Model Binding
    {
        // pagina detalhes funcionarios.

        return view('funcionarios.detalhes', compact('funcionario'));
    }

    public function edit(User $funcionario)
    {
        return view('funcionarios.editar_funcionarios', [
            'funcionario' => $funcionario,
        ]);
    }

    public function update(UpdateFuncionarioRequest $request, User $funcionario)
    {
        // Atualiza os dados do funcionário
        $funcionario->fill($request->all());

        // Atualiza a foto se uma nova for enviada
        if ($request->hasFile('photo')) {
            $funcionario->photo = $request->file('photo')->store('photos', 'public');
        }

        // Salva as alterações
        $funcionario->save();

        return redirect()->route('funcionarios.index')->with('success', 'Funcionário atualizado com sucesso!');
    }

    public function destroy(User $funcionario)
    {

        // Exclui o funcionário
        $funcionario->delete();

        return redirect()->route('funcionarios.index')->with('success', 'Funcionário excluído com sucesso!');
    }
}
