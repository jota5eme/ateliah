<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            // SQLite não suporta ALTER de CHECK constraint (o enum vira um
            // CHECK preso à definição da coluna). Em vez de recriar a tabela
            // inteira à mão, troca a coluna por uma string simples sem CHECK —
            // a validação do tipo já é garantida na camada de aplicação
            // (StoreTrabalhoRequest/UpdateTrabalhoRequest), e o SQLite aqui só
            // existe pra rodar a suíte de testes.
            Schema::table('pecas', function (Blueprint $table) {
                $table->string('tipo_peca_novo')->nullable();
            });
            DB::statement('UPDATE pecas SET tipo_peca_novo = tipo_peca');
            Schema::table('pecas', function (Blueprint $table) {
                $table->dropColumn('tipo_peca');
            });
            Schema::table('pecas', function (Blueprint $table) {
                $table->renameColumn('tipo_peca_novo', 'tipo_peca');
            });

            return;
        }

        DB::statement("ALTER TABLE pecas MODIFY tipo_peca ENUM(
            'vestido', 'calca', 'blusa', 'jaqueta',
            'terno', 'saia', 'camisa', 'casaco', 'bermuda', 'moletom',
            'outro'
        ) NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("UPDATE pecas SET tipo_peca = 'outro' WHERE tipo_peca IN (
            'terno', 'saia', 'camisa', 'casaco', 'bermuda', 'moletom'
        )");

        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        DB::statement("ALTER TABLE pecas MODIFY tipo_peca ENUM(
            'vestido', 'calca', 'blusa', 'jaqueta', 'outro'
        ) NOT NULL");
    }
};
