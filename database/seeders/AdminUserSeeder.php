<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\Usuario;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        $exists = Usuario::where('email', 'adm@thepark.com')->first();
        
        if (!$exists) {
            Usuario::create([
                'nome' => 'Administrador Geral',
                'email' => 'adm@thepark.com',
                'senha' => Hash::make('admin123'),
                'data_nasc' => '1990-01-01',
                'rg' => '000000000',
                'cpf' => '00000000000',
                'telefone' => '00000000000',
                'tipo' => 'adm',
                'ativa' => true
            ]);
            echo "Admin criado com sucesso!\n";
        } else {
            echo "Admin já existe. Atualizando senha e tipo para garantir acesso.\n";
            $exists->update([
                'senha' => Hash::make('admin123'),
                'tipo' => 'adm'
            ]);
        }
    }
}
