<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Reformulação de domínio (Ateliah 2.0): Ordem de Serviço vira Trabalho,
     * que passa a agrupar N peças, cada uma com seus próprios serviços —
     * ver prototipo/conceito.md ("estrutura definitiva"). Sem dados de
     * produção a preservar (projeto em desenvolvimento local), então as
     * tabelas antigas são recriadas do zero em vez de alteradas em lugar.
     */
    public function up(): void
    {
        // Ordem de drop respeita as foreign keys: pagamentos e itemservicos
        // referenciam ordens, então saem primeiro.
        Schema::dropIfExists('pagamentos');
        Schema::dropIfExists('itemservicos');
        Schema::dropIfExists('ordens');

        Schema::create('trabalhos', function (Blueprint $table) {
            $table->id();
            $table->string('numero_trabalho')->unique();
            $table->foreignId('client_id')->constrained('clients');
            $table->foreignId('funcionario_id')->constrained('users');
            $table->enum('status', [
                'recebido',
                'em_producao',
                'pronto',
                'entregue',
                'cancelada',
            ])->default('recebido');
            $table->date('data_abertura');
            $table->date('data_entrega_prevista');
            $table->timestamp('data_producao_iniciada')->nullable();
            $table->timestamp('data_finalizacao')->nullable();
            $table->timestamp('data_cancelamento')->nullable();
            $table->decimal('valor_total', 10, 2);
            $table->decimal('sinal_adiantamento', 10, 2)->nullable();
            $table->decimal('valor_restante', 10, 2);
            $table->enum('forma_pagamento', [
                'dinheiro',
                'cartao_debito',
                'cartao_credito',
                'pix',
                'transferencia',
                'nao_aplicavel',
            ])->nullable();
            $table->text('observacoes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('pecas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trabalho_id')->constrained('trabalhos')->onDelete('cascade');
            $table->enum('tipo_peca', ['vestido', 'calca', 'blusa', 'jaqueta', 'outro']);
            $table->string('descricao_outro_peca')->nullable();
            $table->text('observacoes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('fotos_peca', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peca_id')->constrained('pecas')->onDelete('cascade');
            $table->string('path');
            $table->timestamps();
        });

        Schema::create('servicos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peca_id')->constrained('pecas')->onDelete('cascade');
            $table->foreignId('tipo_servico_id')->nullable()->constrained('tipos_servico');
            $table->decimal('valor', 10, 2);
            $table->text('medidas')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('pagamentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trabalho_id')->constrained('trabalhos')->onDelete('cascade');
            $table->decimal('valor', 10, 2);
            $table->enum('forma_pagamento', [
                'dinheiro',
                'cartao_debito',
                'cartao_credito',
                'pix',
                'transferencia',
            ]);
            $table->date('data_pagamento');
            $table->text('observacoes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pagamentos');
        Schema::dropIfExists('servicos');
        Schema::dropIfExists('fotos_peca');
        Schema::dropIfExists('pecas');
        Schema::dropIfExists('trabalhos');

        Schema::create('ordens', function (Blueprint $table) {
            $table->id();
            $table->string('numero_os')->unique();
            $table->foreignId('client_id')->constrained('clients');
            $table->foreignId('funcionario_id')->constrained('users');
            $table->date('data_abertura');
            $table->date('data_entrega_prevista');
            $table->timestamp('data_finalizacao')->nullable();
            $table->timestamp('data_cancelamento')->nullable();
            $table->enum('status', [
                'aberta',
                'em_andamento',
                'aguardando_material',
                'aguardando_aprovacao',
                'pronta_retirada',
                'finalizada',
                'cancelada',
            ])->default('aberta');
            $table->decimal('valor_total', 10, 2);
            $table->decimal('sinal_adiantamento', 10, 2)->nullable();
            $table->decimal('valor_restante', 10, 2);
            $table->enum('forma_pagamento', [
                'dinheiro',
                'cartao_debito',
                'cartao_credito',
                'pix',
                'transferencia',
                'nao_aplicavel',
            ])->nullable();
            $table->text('observacoes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('itemservicos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ordem_id')->constrained('ordens')->onDelete('cascade');
            $table->string('descricao');
            $table->foreignId('tipo_servico_id')->nullable()->constrained('tipos_servico');
            $table->integer('quantidade');
            $table->decimal('valor_unitario', 10, 2);
            $table->text('medidas')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('pagamentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ordem_id')->constrained('ordens')->onDelete('cascade');
            $table->decimal('valor', 10, 2);
            $table->enum('forma_pagamento', [
                'dinheiro',
                'cartao_debito',
                'cartao_credito',
                'pix',
                'transferencia',
            ]);
            $table->date('data_pagamento');
            $table->text('observacoes')->nullable();
            $table->timestamps();
        });
    }
};
