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
        $ordem = $this->route('ordem');

        return [
            'valor' => ['required', 'numeric', 'min:0.01', 'max:'.$ordem->valor_restante],
            'forma_pagamento' => 'required|in:dinheiro,cartao_debito,cartao_credito,pix,transferencia',
            'data_pagamento' => 'nullable|date',
            'observacoes' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'valor.max' => 'O valor do pagamento não pode ultrapassar o valor restante da Ordem de Serviço (R$ :max).',
        ];
    }
}
