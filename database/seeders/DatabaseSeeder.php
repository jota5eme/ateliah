<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Execute os seeders da aplicação.
     */
    public function run(): void
    {
        // Inicia uma transação para garantir integridade dos dados
        DB::beginTransaction();

        try {
            $this->call([
                AdminUserSeeder::class
            ]);

            DB::commit();
            echo "Todos os seeders foram executados com sucesso!\n";
        } catch (\Exception $e) {
            DB::rollBack();
            echo "Erro ao executar os seeders: " . $e->getMessage() . "\n";
        }
    }
}