
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('ordens', function (Blueprint $table) {
            $table->id();
            $table->string('numero_os')->unique();
            $table->foreignId('client_id')->constrained('clients');
            $table->foreignId('funcionario_id')->constrained('users');
            $table->date('data_abertura');
            $table->date('data_entrega_prevista');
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
    }

    public function down()
    {
        Schema::dropIfExists('ordens');
    }
};
