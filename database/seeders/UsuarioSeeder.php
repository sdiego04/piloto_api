<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use RuntimeException;

final class UsuarioSeeder extends SeederDeExemplo
{
    public const USUARIOS = [
        ['uid' => self::UID_USUARIO, 'nome' => 'Responsável Exemplo', 'email' => self::EMAIL_USUARIO, 'cpf' => '52998224725'],
        ['uid' => 'a7460c12-90be-46ff-9e97-e7c08342ed12', 'nome' => 'Usuário Exemplo 01', 'email' => 'usuario01.seed@example.com', 'cpf' => '90000000175'],
        ['uid' => 'a7460c12-90be-46ff-9e97-e7c08342ed13', 'nome' => 'Usuário Exemplo 02', 'email' => 'usuario02.seed@example.com', 'cpf' => '90000000256'],
        ['uid' => 'a7460c12-90be-46ff-9e97-e7c08342ed14', 'nome' => 'Usuário Exemplo 03', 'email' => 'usuario03.seed@example.com', 'cpf' => '90000000337'],
        ['uid' => 'a7460c12-90be-46ff-9e97-e7c08342ed15', 'nome' => 'Usuário Exemplo 04', 'email' => 'usuario04.seed@example.com', 'cpf' => '90000000418'],
        ['uid' => 'a7460c12-90be-46ff-9e97-e7c08342ed16', 'nome' => 'Usuário Exemplo 05', 'email' => 'usuario05.seed@example.com', 'cpf' => '90000000507'],
        ['uid' => 'a7460c12-90be-46ff-9e97-e7c08342ed17', 'nome' => 'Usuário Exemplo 06', 'email' => 'usuario06.seed@example.com', 'cpf' => '90000000680'],
        ['uid' => 'a7460c12-90be-46ff-9e97-e7c08342ed18', 'nome' => 'Usuário Exemplo 07', 'email' => 'usuario07.seed@example.com', 'cpf' => '90000000760'],
        ['uid' => 'a7460c12-90be-46ff-9e97-e7c08342ed19', 'nome' => 'Usuário Exemplo 08', 'email' => 'usuario08.seed@example.com', 'cpf' => '90000000841'],
        ['uid' => 'a7460c12-90be-46ff-9e97-e7c08342ed1a', 'nome' => 'Usuário Exemplo 09', 'email' => 'usuario09.seed@example.com', 'cpf' => '90000000922'],
    ];

    protected function semear(): void
    {
        $academiaId = $this->academiaId();
        DB::transaction(function () use ($academiaId): void {
            foreach (self::USUARIOS as $dados) {
                $usuario = DB::table('usuarios')->where('uid', $dados['uid'])->first();
                if ($usuario !== null) {
                    if ((int) $usuario->academia_id !== $academiaId || $usuario->email !== $dados['email']) {
                        throw new RuntimeException('Um usuário de exemplo possui e-mail ou academia diferentes dos esperados.');
                    }

                    continue;
                }

                if (DB::table('usuarios')->where('email', $dados['email'])->exists()) {
                    throw new RuntimeException('Um e-mail reservado para usuário de exemplo já está em uso.');
                }

                DB::table('usuarios')->insert([
                    'uid' => $dados['uid'],
                    'academia_id' => $academiaId,
                    'administrador' => $dados['uid'] === self::UID_USUARIO,
                    'nome' => $dados['nome'],
                    'email' => $dados['email'],
                    'tipo_pessoa' => 0,
                    'cpf' => $dados['cpf'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });
    }
}
