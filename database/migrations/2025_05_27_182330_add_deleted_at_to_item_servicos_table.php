<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('itemservicos', function (Blueprint $table) {
            if (! Schema::hasColumn('itemservicos', 'deleted_at')) { // Verifica se a coluna já não existe
                $table->softDeletes(); // Isso adiciona uma coluna `deleted_at` nullable timestamp
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('itemservicos', function (Blueprint $table) {
            if (Schema::hasColumn('item_servicos', 'deleted_at')) {
                $table->dropSoftDeletes(); // Isso remove a coluna `deleted_at`
            }
        });
    }
};
