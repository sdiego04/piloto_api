<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Dominio\Autenticacao\Servicos\AutenticacaoService;
use App\Dominio\Usuario\Application\IdentidadeUsuario;
use Illuminate\Support\Facades\DB;
use RuntimeException;

final class AutenticacaoSeeder extends SeederDeExemplo
{
    protected function semear(): void
    {
        $usuario = app(IdentidadeUsuario::class)->buscarPorEmail(self::EMAIL_USUARIO);
        $uid = $usuario === null ? null : DB::table('usuarios')->where('id', $usuario->id)->value('uid');
        if ($usuario === null || $usuario->academiaId !== $this->academiaId() || $uid !== self::UID_USUARIO) {
            throw new RuntimeException('Usuário de exemplo não encontrado na academia. Execute UsuarioSeeder primeiro.');
        }

        if (DB::table('autenticacoes')->where('usuario_id', $usuario->id)->exists()) {
            return;
        }

        $senha = config('seeders.senha_exemplo');
        if (! is_string($senha) || mb_strlen($senha) < 8) {
            throw new RuntimeException('Configure SEED_SENHA_EXEMPLO com pelo menos oito caracteres.');
        }

        app(AutenticacaoService::class)->criarCredencial($usuario->id, $senha);
    }
}
