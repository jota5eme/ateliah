<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePagamentoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $trabalho = $this->route('trabalho');

        return [
            'valor' => ['required', 'numeric', 'min:0.01', 'max:'.$trabalho->valor_restante],
            'forma_pagamento' => 'required|in:dinheiro,cartao_debito,cartao_credito,pix,transferencia',
            'data_pagamento' => 'nullable|date',
            'observacoes' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'valor.max' => 'O valor do pagamento não pode ultrapassar o valor restante do Trabalho (R$ :max).',
        ];
    }
}
