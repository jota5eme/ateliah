<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('itemservicos', function (Blueprint $table) {
            $table->foreignId('tipo_servico_id')->nullable()->after('descricao')->constrained('tipos_servico');
        });

        // UPDATE ... JOIN não é portável entre MySQL e SQLite (usado nos testes),
        // então o backfill é feito tipo a tipo (só 5 registros em tipos_servico).
        foreach (DB::table('tipos_servico')->get() as $tipo) {
            DB::table('itemservicos')
                ->where('tipo_servico', $tipo->slug)
                ->update(['tipo_servico_id' => $tipo->id]);
        }

        Schema::table('itemservicos', function (Blueprint $table) {
            $table->dropColumn('tipo_servico');
        });
    }

    public function down()
    {
        Schema::table('itemservicos', function (Blueprint $table) {
            $table->enum('tipo_servico', ['ajuste', 'confeccao', 'reparo', 'customizacao', 'outro'])->nullable();
        });

        foreach (DB::table('tipos_servico')->get() as $tipo) {
            DB::table('itemservicos')
                ->where('tipo_servico_id', $tipo->id)
                ->update(['tipo_servico' => $tipo->slug]);
        }

        Schema::table('itemservicos', function (Blueprint $table) {
            $table->dropConstrainedForeignId('tipo_servico_id');
        });
    }
};
