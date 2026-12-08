<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Dominio\Autenticacao\Servicos\AutenticacaoService;
use Illuminate\Support\Facades\DB;
use RuntimeException;

final class AutenticacaoSeeder extends SeederDeExemplo
{
    protected function semear(): void
    {
        $academiaId = $this->academiaId();
        DB::transaction(function () use ($academiaId): void {
            $pendentes = [];
            $credenciais = [];
            foreach (UsuarioSeeder::USUARIOS as $dados) {
                $usuario = DB::table('usuarios')->where('uid', $dados['uid'])->first();
                if ($usuario === null || (int) $usuario->academia_id !== $academiaId || $usuario->email !== $dados['email']) {
                    throw new RuntimeException('Usuário de exemplo não encontrado na academia. Execute UsuarioSeeder primeiro.');
                }

                $credencial = DB::table('autenticacoes')->where('usuario_id', $usuario->id)->first();
                if ($credencial === null) {
                    $pendentes[] = (int) $usuario->id;
                } elseif (! $credencial->ativo) {
                    throw new RuntimeException('Uma credencial de exemplo está inativa; ela não será alterada pelo seed.');
                } else {
                    $credenciais[] = $credencial->senha_hash;
                }
            }

            if ($pendentes === []) {
                return;
            }
            $senha = config('seeders.senha_exemplo');
            if (! is_string($senha) || mb_strlen($senha) < 8) {
                throw new RuntimeException('Configure SEED_SENHA_EXEMPLO com pelo menos oito caracteres.');
            }
            foreach ($credenciais as $hash) {
                if (! password_verify($senha, $hash)) {
                    throw new RuntimeException('A senha configurada não corresponde a uma credencial de exemplo existente; ela não será alterada.');
                }
            }
            foreach ($pendentes as $usuarioId) {
                app(AutenticacaoService::class)->criarCredencial($usuarioId, $senha);
            }
        });
    }
}
