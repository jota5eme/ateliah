<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFuncionarioRequest;
use App\Http\Requests\UpdateFuncionarioRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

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

    public function exibirCadastrarFuncionarios()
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

        try {
            $funcionario->save();
        } catch (\Exception $e) {
            Log::error('Exceção ao salvar funcionário: '.$e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'funcionario_data' => $funcionario->toArray(),
            ]);

            return back()->with('error', 'Erro ao salvar funcionário. Tente novamente.')->withInput();
        }

        return redirect()->route('funcionarios.index')->with('success', 'Funcionário cadastrado com sucesso!')->with('user', $funcionario);
    }

    public function show(User $funcionario) // Route Model Binding
    {
        // pagina detalhes funcionarios.

        return view('funcionarios.detalhes', compact('funcionario'));
    }
''
    public function edit(User $funcionario)
    {
        return view('funcionarios.editar_funcionarios', [
            'funcionario' => $funcionario,
        ]);
    }

    public function update(UpdateFuncionarioRequest $request, User $funcionario)
    {
        // Guarda o path da foto atual ANTES de qualquer fill/atribuição — se
        // ler depois do fill(), 'photo' já teria sido sobrescrito pelo
        // UploadedFile bruto (fill($request->except(...)) inclui arquivos),
        // e Storage::delete() quebraria tentando converter o objeto pra string.
        $fotoAntiga = $funcionario->photo;

        // Atualiza os dados do funcionário. Senha e foto ficam de fora do
        // fill em massa: senha vazia significa "manter a atual", e foto é
        // tratada à parte logo abaixo (é um arquivo, não um valor de coluna).
        $funcionario->fill($request->except('password', 'photo'));

        if ($request->filled('password')) {
            $funcionario->password = $request->password;
        }

        // Atualiza a foto se uma nova for enviada, apagando a antiga do storage
        if ($request->hasFile('photo')) {
            $funcionario->photo = $request->file('photo')->store('photos', 'public');
            if ($fotoAntiga) {
                Storage::disk('public')->delete($fotoAntiga);
            }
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
