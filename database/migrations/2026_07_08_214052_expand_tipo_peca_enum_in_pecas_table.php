<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Cria coluna temporária string
        Schema::table('pecas', function (Blueprint $table) {
            $table->string('tipo_peca_novo', 50)->nullable();
        });

        // Copia os dados
        DB::statement('UPDATE pecas SET tipo_peca_novo = tipo_peca');

        // Remove a coluna antiga (que tinha o ENUM do MySQL)
        Schema::table('pecas', function (Blueprint $table) {
            $table->dropColumn('tipo_peca');
        });

        // Renomeia para o nome original
        Schema::table('pecas', function (Blueprint $table) {
            $table->renameColumn('tipo_peca_novo', 'tipo_peca');
        });
    }

    public function down(): void
    {
        Schema::table('pecas', function (Blueprint $table) {
            $table->string('tipo_peca', 50)->change();
        });
    }
};
