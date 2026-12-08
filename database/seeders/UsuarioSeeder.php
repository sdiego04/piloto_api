<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use RuntimeException;

final class UsuarioSeeder extends SeederDeExemplo
{
    protected function semear(): void
    {
        $academiaId = $this->academiaId();
        $usuario = DB::table('usuarios')->where('uid', self::UID_USUARIO)->first();

        if ($usuario !== null) {
            if ((int) $usuario->academia_id !== $academiaId || $usuario->email !== self::EMAIL_USUARIO) {
                throw new RuntimeException('O usuário de exemplo possui e-mail ou academia diferentes dos esperados.');
            }

            return;
        }

        if (DB::table('usuarios')->where('email', self::EMAIL_USUARIO)->exists()) {
            throw new RuntimeException('O e-mail reservado para o usuário de exemplo já está em uso.');
        }

        DB::table('usuarios')->insert([
            'uid' => self::UID_USUARIO,
            'academia_id' => $academiaId,
            'nome' => 'Responsável Exemplo',
            'email' => self::EMAIL_USUARIO,
            'tipo_pessoa' => 0,
            'cpf' => '52998224725',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
