<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('ordens', function (Blueprint $table) {
            $table->timestamp('data_cancelamento')->nullable()->after('data_finalizacao');
        });
    }

    public function down()
    {
        Schema::table('ordens', function (Blueprint $table) {
            $table->dropColumn('data_cancelamento');
        });
    }
};
