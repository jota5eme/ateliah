<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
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

    public function down()
    {
        Schema::dropIfExists('pagamentos');
    }
};
