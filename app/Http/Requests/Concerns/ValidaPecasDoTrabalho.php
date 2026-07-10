<?php

namespace App\Http\Requests\Concerns;

use Illuminate\Validation\Validator;

/**
 * Compartilhado entre StoreTrabalhoRequest e UpdateTrabalhoRequest — as duas
 * validam a mesma estrutura de peças/serviços do payload (Update só acrescenta
 * os campos `*.id`, usados pra saber o que já existe vs o que é novo).
 */
trait ValidaPecasDoTrabalho
{
    protected function regrasPecasEServicos(): array
    {
        return [
            'pecas' => 'required|array|min:1',
            'pecas.*.tipo_peca' => 'required|exists:tipos_peca,slug',
            'pecas.*.descricao_outro_peca' => 'nullable|required_if:pecas.*.tipo_peca,outro|string',
            'pecas.*.observacoes' => 'nullable|string',
            'pecas.*.fotos' => 'nullable|array|max:4',
            'pecas.*.fotos.*' => 'nullable|image|max:4096',

            'pecas.*.servicos' => 'required|array|min:1',
            'pecas.*.servicos.*.tipo_servico_id' => 'nullable|exists:tipos_servico,id',
            'pecas.*.servicos.*.valor' => 'required|numeric|min:0',
            'pecas.*.servicos.*.medidas' => 'nullable|string',
        ];
    }

    /**
     * O teto do sinal só dá pra checar depois que as regras básicas
     * passarem (precisa somar pecas.*.servicos.*.valor do próprio payload,
     * já que valor_total nunca vem do cliente — é sempre recalculado no
     * servidor). Mesma proteção que StorePagamentoRequest já tem pra
     * pagamentos avulsos, aplicada aqui pro sinal.
     */
    protected function validarTetoDoSinal(Validator $validator): void
    {
        $sinal = (float) $this->input('sinal_adiantamento', 0);

        if ($sinal <= 0) {
            return;
        }

        $valorTotal = collect($this->input('pecas', []))
            ->flatMap(fn ($peca) => $peca['servicos'] ?? [])
            ->sum(fn ($servico) => (float) ($servico['valor'] ?? 0));

        if ($sinal > $valorTotal) {
            $validator->errors()->add('sinal_adiantamento', 'O sinal não pode ser maior que o valor total dos serviços (R$ '.number_format($valorTotal, 2, ',', '.').').');
        }
    }
}
