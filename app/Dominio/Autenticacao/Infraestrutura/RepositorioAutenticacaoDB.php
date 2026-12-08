<?php

declare(strict_types=1);

namespace App\Dominio\Autenticacao\Infraestrutura;

use App\Dominio\Autenticacao\Contratos\RepositorioAutenticacao;
use DateTimeImmutable;
use Illuminate\Support\Facades\DB;

final class RepositorioAutenticacaoDB implements RepositorioAutenticacao
{
    public function criar(int $usuarioId, string $senhaHash): void
    {
        DB::table('autenticacoes')->insert([
            'usuario_id' => $usuarioId,
            'senha_hash' => $senhaHash,
            'ativo' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function senhaHash(int $usuarioId): ?string
    {
        return DB::table('autenticacoes')->where('usuario_id', $usuarioId)->where('ativo', true)->value('senha_hash');
    }

    public function iniciar(int $usuarioId, string $tokenHash, DateTimeImmutable $tokenExpira, string $refreshHash, DateTimeImmutable $refreshExpira): void
    {
        DB::table('autenticacoes')->where('usuario_id', $usuarioId)->where('ativo', true)->update([
            'token' => $tokenHash,
            'data_expiracao_token' => $tokenExpira,
            'refresh_token' => $refreshHash,
            'data_expiracao_refresh_token' => $refreshExpira,
            'updated_at' => now(),
        ]);
    }

    public function usuarioPorToken(string $tokenHash, DateTimeImmutable $agora): ?int
    {
        $id = DB::table('autenticacoes')->where('token', $tokenHash)->where('ativo', true)
            ->where('data_expiracao_token', '>', $agora)->value('usuario_id');

        return $id === null ? null : (int) $id;
    }

    public function usuarioPorRefresh(string $refreshHash, DateTimeImmutable $agora): ?int
    {
        $id = DB::table('autenticacoes')->where('refresh_token', $refreshHash)->where('ativo', true)
            ->where('data_expiracao_refresh_token', '>', $agora)->value('usuario_id');

        return $id === null ? null : (int) $id;
    }

    public function renovar(int $usuarioId, string $refreshAnterior, DateTimeImmutable $agora, string $tokenHash, DateTimeImmutable $tokenExpira, string $refreshHash, DateTimeImmutable $refreshExpira): bool
    {
        return DB::table('autenticacoes')->where('usuario_id', $usuarioId)->where('ativo', true)
            ->where('refresh_token', $refreshAnterior)->where('data_expiracao_refresh_token', '>', $agora)
            ->update([
                'token' => $tokenHash,
                'data_expiracao_token' => $tokenExpira,
                'refresh_token' => $refreshHash,
                'data_expiracao_refresh_token' => $refreshExpira,
                'updated_at' => now(),
            ]) === 1;
    }

    public function encerrar(string $tokenHash): void
    {
        DB::table('autenticacoes')->where('token', $tokenHash)->update([
            'token' => null,
            'data_expiracao_token' => null,
            'refresh_token' => null,
            'data_expiracao_refresh_token' => null,
            'updated_at' => now(),
        ]);
    }

    public function encerrarPorRefresh(string $refreshHash, DateTimeImmutable $agora): bool
    {
        return DB::table('autenticacoes')->where('refresh_token', $refreshHash)->where('ativo', true)
            ->where('data_expiracao_refresh_token', '>', $agora)
            ->update([
                'token' => null,
                'data_expiracao_token' => null,
                'refresh_token' => null,
                'data_expiracao_refresh_token' => null,
                'updated_at' => now(),
            ]) === 1;
    }
}
