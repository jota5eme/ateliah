<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFuncionarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $funcionario = $this->route('funcionario');

        return [
            'name' => 'required|string|max:255',
            'usuario' => ['required', 'string', 'max:255', Rule::unique('users', 'usuario')->ignore($funcionario)],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($funcionario)],
            'cpf' => ['required', 'string', 'max:14', Rule::unique('users', 'cpf')->ignore($funcionario)],
            'nivel_acesso' => 'required|in:funcionario,gerente,administrador',
            'data_nascimento' => 'nullable|date',
            'genero' => 'nullable|string|max:50',
            'telefone' => 'nullable|string|max:20',
            'endereco' => 'nullable|string|max:255',
            'cidade' => 'nullable|string|max:100',
            'estado' => 'nullable|string|max:100',
            'cep' => 'nullable|string|max:9',
            'cargo' => 'required|in:costureiro,atendente,gerente,administrativo',
            'departamento' => 'required|in:producao,atendimento,administrativo',
            'data_admissao' => 'nullable|date',
            'salario' => 'nullable|numeric|min:0',
        ];
    }
}
