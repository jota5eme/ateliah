<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        try {
            DB::beginTransaction();

            // Verifica se já existe um admin
            if (!User::where('usuario', 'admin')->exists()) {
                User::create([
                    'name' => 'Administrador',
                    'usuario' => 'admin',
                    'email' => 'admin@admin.com',
                    'password' => Hash::make('senha123'),
                    'nivel_acesso' => 'administrador',
                    'data_admissao' => now(),
                    'cpf' => '000.000.000-00',
                    'telefone' => '(00) 00000-0000',
                    'cargo' => 'Administrador do Sistema',
                    'departamento' => 'Tecnologia',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Usando echo em vez de $this->command
                echo "Usuário administrador criado com sucesso!\n";
            } else {
                echo "Usuário administrador já existe!\n";
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            echo "Erro ao criar usuário administrador: " . $e->getMessage() . "\n";
        }
    }
}