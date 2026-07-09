<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTrabalhoRequest extends FormRequest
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
            'data_prova' => 'nullable|date',
            'status' => 'required|in:recebido,em_producao,pronto,entregue,cancelada',
            'funcionario_id' => 'required|exists:users,id',
            'sinal_adiantamento' => 'nullable|numeric|min:0',
            'forma_pagamento' => 'nullable|string',
            'observacoes' => 'nullable|string',

            'pecas' => 'required|array|min:1',
            'pecas.*.id' => 'nullable|exists:pecas,id',
            'pecas.*.tipo_peca' => 'required|in:vestido,calca,blusa,jaqueta,terno,saia,camisa,casaco,bermuda,moletom,outro',
            'pecas.*.descricao_outro_peca' => 'nullable|required_if:pecas.*.tipo_peca,outro|string',
            'pecas.*.observacoes' => 'nullable|string',
            'pecas.*.fotos' => 'nullable|array|max:4',
            'pecas.*.fotos.*' => 'nullable|image|max:4096',

            'pecas.*.servicos' => 'required|array|min:1',
            'pecas.*.servicos.*.id' => 'nullable|exists:servicos,id',
            'pecas.*.servicos.*.tipo_servico_id' => 'nullable|exists:tipos_servico,id',
            'pecas.*.servicos.*.valor' => 'required|numeric|min:0',
            'pecas.*.servicos.*.medidas' => 'nullable|string',
        ];
    }
}
