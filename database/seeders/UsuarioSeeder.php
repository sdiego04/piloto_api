<?php

namespace Database\Seeders;

use App\Dominio\ObjetoDeValor\Uid;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UsuarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $registros = [
            [
                'uid' => (string) Uid::gerar(),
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
                'uid' => (string) Uid::gerar(),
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
        ];

        foreach ($registros as $registro) {
            $uidAtual = DB::table('usuarios')->where('email', $registro['email'])->value('uid');
            if (is_string($uidAtual) && Uid::valido($uidAtual)) {
                $registro['uid'] = $uidAtual;
            }

            DB::table('usuarios')->updateOrInsert(
                ['email' => $registro['email']],
                $registro
            );
        }
    }
}
