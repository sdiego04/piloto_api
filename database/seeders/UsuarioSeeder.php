<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UsuarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('usuarios')->insert([
            [
                'uid' => 'pf-001',
                'tipo_pessoa' => 0,
                'email' => 'ana.silva@example.com',
                'senha' => bcrypt('senha123'),
                'cpf' => '52998224725',
                'nome' => 'Ana Silva',
                'sobrenome' => 'Silva',
                'data_nascimento' => '1990-04-15',
                'cnpj' => null,
                'razao_social' => null,
                'nome_fantasia' => null,
                'inscricao_estadual' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'uid' => 'pf-002',
                'tipo_pessoa' => 0,
                'email' => 'bruno.santos@example.com',
                'senha' => bcrypt('senha123'),
                'cpf' => '11144477735',
                'nome' => 'Bruno',
                'sobrenome' => 'Santos',
                'data_nascimento' => '1985-09-22',
                'cnpj' => null,
                'razao_social' => null,
                'nome_fantasia' => null,
                'inscricao_estadual' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
