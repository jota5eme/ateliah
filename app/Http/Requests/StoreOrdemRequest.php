<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrdemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'client_id' => 'required|exists:clients,id',
            'data_abertura' => 'required|date',
            'data_entrega_prevista' => 'required|date',
            'valor_total' => 'required|numeric|min:0',
            'sinal_adiantamento' => 'nullable|numeric|min:0',
            'forma_pagamento' => 'required',
            'itens' => 'required|array|min:1',
            'itens.*.descricao' => 'required|string',
            'itens.*.tipo_servico_id' => 'required|exists:tipos_servico,id',
            'itens.*.quantidade' => 'required|integer|min:1',
            'itens.*.valor_unitario' => 'required|numeric|min:0',
        ];
    }
}
