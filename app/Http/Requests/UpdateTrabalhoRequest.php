<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ValidaPecasDoTrabalho;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateTrabalhoRequest extends FormRequest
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
            'status' => 'required|in:recebido,em_producao,pronto,entregue,cancelada',
            'funcionario_id' => 'required|exists:users,id',
            'sinal_adiantamento' => 'nullable|numeric|min:0',
            'forma_pagamento' => ['nullable', Rule::in(['dinheiro', 'cartao_debito', 'cartao_credito', 'pix', 'transferencia', 'nao_aplicavel'])],
            'observacoes' => 'nullable|string',

            // Além da Store: identifica o que já existe pra diferenciar
            // criação de atualização em sincronizarPecas().
            'pecas.*.id' => 'nullable|exists:pecas,id',
            'pecas.*.servicos.*.id' => 'nullable|exists:servicos,id',
        ]);
    }

    /**
     * Mesma proteção de StoreTrabalhoRequest: sinal não pode passar do
     * valor total calculado a partir do próprio payload de peças/serviços.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(fn (Validator $validator) => $this->validarTetoDoSinal($validator));
    }
}
