<?php

namespace App\Dominio\Autenticacao\Contratos;

use App\Dominio\Autenticacao\Entidades\Autenticacao;

interface RepositorioAutenticacao
{
    public function salvar(Autenticacao $autenticacao): void;

    public function atualizar(Autenticacao $autenticacao): void;

    public function obterPorId(int $id): ?Autenticacao;

    public function obterPorUsuarioId(int $usuarioId): ?Autenticacao;

    public function obterPorToken(string $token): ?Autenticacao;

    public function obterPorRefreshToken(string $refreshToken): ?Autenticacao;

    public function revogarRefreshToken(int $autenticacaoId): void;

    public function deletar(int $id): void;

    public function listar(int $pagina = 1, int $limite = 10): array;

    public function contar(): int;
}
