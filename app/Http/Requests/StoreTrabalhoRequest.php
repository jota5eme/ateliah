<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ValidaPecasDoTrabalho;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreTrabalhoRequest extends FormRequest
{
    use ValidaPecasDoTrabalho;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return array_merge($this->regrasPecasEServicos(), [
            'client_id' => 'required|exists:clients,id',
            'data_abertura' => 'required|date',
            'data_entrega_prevista' => 'required|date|after_or_equal:data_abertura',
            'data_prova' => 'nullable|date',
            'sinal_adiantamento' => 'nullable|numeric|min:0',
            'forma_pagamento' => ['required', Rule::in(['dinheiro', 'cartao_debito', 'cartao_credito', 'pix', 'transferencia', 'nao_aplicavel'])],
            'observacoes' => 'nullable|string',
        ]);
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(fn (Validator $validator) => $this->validarTetoDoSinal($validator));
    }
}
