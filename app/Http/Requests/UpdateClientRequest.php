<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'cpf' => ['required', 'string', 'max:14', Rule::unique('clients', 'cpf')->ignore($this->route('cliente'))],
            'email' => 'required|string|email|max:255',
            'telefone' => 'required|string|max:15',
            'endereco' => 'required|string|max:255',
            'cidade' => 'required|string|max:100',
            'estado' => 'required|string|max:100',
            'cep' => 'required|string|max:10',
        ];
    }
}
