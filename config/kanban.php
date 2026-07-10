<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Colunas do Kanban de Trabalhos
    |--------------------------------------------------------------------------
    |
    | Cores amostradas por pixel direto do protótipo (prototipo1.png, painel
    | "Trabalhos") — não são tons padrão do Tailwind. No protótipo o título de
    | cada coluna usa sempre a mesma cor neutra escura; só o "pill" da
    | contagem muda de cor por coluna (fundo claro + texto escuro no tom da
    | própria coluna). É paleta de apresentação, não regra de negócio — fica
    | em config em vez de hardcoded no TrabalhoController.
    |
    */

    'status_colunas' => [
        'recebido' => ['titulo' => 'Recebidos', 'cor_borda' => '#E85D75', 'cor_fundo_coluna' => '#FCEAE8', 'cor_fundo_count' => '#FADFE3', 'cor_texto_count' => '#973C4C'],
        'em_producao' => ['titulo' => 'Em Produção', 'cor_borda' => '#F59E0B', 'cor_fundo_coluna' => '#FDF1DE', 'cor_fundo_count' => '#FDECCE', 'cor_texto_count' => '#9F6707'],
        'pronto' => ['titulo' => 'Prontos', 'cor_borda' => '#10B981', 'cor_fundo_coluna' => '#EFF0E5', 'cor_fundo_count' => '#CFF1E6', 'cor_texto_count' => '#0A7854'],
        'entregue' => ['titulo' => 'Entregues', 'cor_borda' => '#6B7280', 'cor_fundo_coluna' => '#F7F3F1', 'cor_fundo_count' => '#E1E3E6', 'cor_texto_count' => '#464A53'],
    ],

];
