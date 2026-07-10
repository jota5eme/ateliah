<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePerfilRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($this->user()->id)],
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];

        // "senha atual" só entra na validação quando o usuário realmente
        // preencheu uma nova senha — senão o campo (sempre presente no form,
        // mesmo vazio) faria o current_password falhar em toda atualização
        // de nome/e-mail/foto que não mexe em senha nenhuma.
        if ($this->filled('password')) {
            $rules['senha_atual'] = ['required', 'current_password'];
            $rules['password'] = ['string', 'min:8', 'confirmed'];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Informe seu nome.',
            'email.required' => 'Informe seu e-mail.',
            'email.email' => 'Informe um e-mail válido.',
            'email.unique' => 'Esse e-mail já está em uso.',
            'senha_atual.required' => 'Informe a senha atual pra trocar de senha.',
            'senha_atual.current_password' => 'Senha atual incorreta.',
            'password.min' => 'A nova senha precisa ter pelo menos 8 caracteres.',
            'password.confirmed' => 'A confirmação não corresponde à nova senha.',
            'photo.image' => 'O arquivo precisa ser uma imagem.',
            'photo.mimes' => 'A foto precisa ser JPEG, PNG, JPG ou GIF.',
            'photo.max' => 'A foto precisa ter no máximo 2MB.',
        ];
    }
}
