<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('tipos_servico', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('slug')->unique();
            $table->boolean('ativo')->default(true);
            $table->timestamps();
        });

        DB::table('tipos_servico')->insert([
            ['nome' => 'Ajuste', 'slug' => 'ajuste', 'ativo' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nome' => 'Confecção', 'slug' => 'confeccao', 'ativo' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nome' => 'Reparo', 'slug' => 'reparo', 'ativo' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nome' => 'Customização', 'slug' => 'customizacao', 'ativo' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nome' => 'Outro', 'slug' => 'outro', 'ativo' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('tipos_servico');
    }
};
