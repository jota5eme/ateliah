<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrdemRequest extends FormRequest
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
            'data_entrega_prevista' => 'required|date|after_or_equal:data_abertura',
            'status' => 'required|in:aberta,em_andamento,aguardando_material,aguardando_aprovacao,pronta_retirada,finalizada,cancelada',
            'funcionario_id' => 'required|exists:users,id',
            'valor_total' => 'required|numeric|min:0',
            'sinal_adiantamento' => 'nullable|numeric|min:0',
            'forma_pagamento' => 'nullable|string',
            'observacoes' => 'nullable|string',
            'itens' => 'required|array|min:1',
            'itens.*.descricao' => 'required|string',
            'itens.*.tipo_servico_id' => 'nullable|exists:tipos_servico,id',
            'itens.*.quantidade' => 'required|integer|min:1',
            'itens.*.valor_unitario' => 'required|numeric|min:0',
            'itens.*.medidas' => 'nullable|string',
            'itens.*.id' => 'nullable|exists:itemservicos,id',
        ];
    }
}
