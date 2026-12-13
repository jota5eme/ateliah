<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('configuracoes', function (Blueprint $table) {
            $table->id();
            $table->string('nome')->default('Ateliah');
            $table->string('endereco')->nullable();
            $table->string('telefone')->nullable();
            $table->unsignedInteger('dias_historico_entregues')->default(60);
            $table->timestamps();
        });

        DB::table('configuracoes')->insert([
            'nome' => 'Ateliah',
            'endereco' => null,
            'telefone' => null,
            'dias_historico_entregues' => 60,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('configuracoes');
    }
};
