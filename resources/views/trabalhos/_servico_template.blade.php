{{-- Template: um serviço — compartilhado entre cadastrar_trabalho.blade.php e
     editar_trabalho.blade.php (clonado via JS, ver wizard-peca-shared.js /
     trabalho-*.js). Depende de $tiposServico estar disponível na view que o inclui. --}}
<template id="servico-template">
    <div class="servico-linha grid grid-cols-1 sm:grid-cols-[2fr_1fr_2fr_auto] gap-2 items-center">
        <select name="pecas[__P__][servicos][__S__][tipo_servico_id]" class="servico-tipo h-10 px-3 border border-border bg-white rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
            <option value="">Tipo de serviço...</option>
            @foreach ($tiposServico as $tipo)
                <option value="{{ $tipo->id }}">{{ $tipo->nome }}</option>
            @endforeach
        </select>
        <input type="number" step="0.01" min="0" name="pecas[__P__][servicos][__S__][valor]" required placeholder="Valor (R$)"
            class="servico-valor h-10 px-3 border border-border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
        <input type="text" name="pecas[__P__][servicos][__S__][medidas]" placeholder="Medidas / detalhes"
            class="h-10 px-3 border border-border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-ateliah-500">
        <button type="button" class="removeServicoBtn text-error hover:opacity-70" title="Remover serviço">
            <i class="fas fa-trash-alt"></i>
        </button>
    </div>
</template>
