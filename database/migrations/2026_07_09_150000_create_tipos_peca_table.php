<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tipos_peca', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('slug')->unique();
            $table->boolean('ativo')->default(true);
            $table->timestamps();
        });

        $agora = now();
        DB::table('tipos_peca')->insert([
            ['nome' => 'Vestido', 'slug' => 'vestido', 'ativo' => true, 'created_at' => $agora, 'updated_at' => $agora],
            ['nome' => 'Calça', 'slug' => 'calca', 'ativo' => true, 'created_at' => $agora, 'updated_at' => $agora],
            ['nome' => 'Blusa', 'slug' => 'blusa', 'ativo' => true, 'created_at' => $agora, 'updated_at' => $agora],
            ['nome' => 'Jaqueta', 'slug' => 'jaqueta', 'ativo' => true, 'created_at' => $agora, 'updated_at' => $agora],
            ['nome' => 'Terno', 'slug' => 'terno', 'ativo' => true, 'created_at' => $agora, 'updated_at' => $agora],
            ['nome' => 'Saia', 'slug' => 'saia', 'ativo' => true, 'created_at' => $agora, 'updated_at' => $agora],
            ['nome' => 'Camisa', 'slug' => 'camisa', 'ativo' => true, 'created_at' => $agora, 'updated_at' => $agora],
            ['nome' => 'Casaco', 'slug' => 'casaco', 'ativo' => true, 'created_at' => $agora, 'updated_at' => $agora],
            ['nome' => 'Bermuda', 'slug' => 'bermuda', 'ativo' => true, 'created_at' => $agora, 'updated_at' => $agora],
            ['nome' => 'Moletom', 'slug' => 'moletom', 'ativo' => true, 'created_at' => $agora, 'updated_at' => $agora],
            ['nome' => 'Outro', 'slug' => 'outro', 'ativo' => true, 'created_at' => $agora, 'updated_at' => $agora],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('tipos_peca');
    }
};
