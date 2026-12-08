<?php

declare(strict_types=1);

namespace App\Dominio\Autenticacao\Contratos;

use DateTimeImmutable;

interface RepositorioAutenticacao
{
    public function criar(int $usuarioId, string $senhaHash): void;

    public function senhaHash(int $usuarioId): ?string;

    public function iniciar(int $usuarioId, string $tokenHash, DateTimeImmutable $tokenExpira, string $refreshHash, DateTimeImmutable $refreshExpira): void;

    public function usuarioPorToken(string $tokenHash, DateTimeImmutable $agora): ?int;

    public function usuarioPorRefresh(string $refreshHash, DateTimeImmutable $agora): ?int;

    public function renovar(int $usuarioId, string $refreshAnterior, DateTimeImmutable $agora, string $tokenHash, DateTimeImmutable $tokenExpira, string $refreshHash, DateTimeImmutable $refreshExpira): bool;

    public function encerrar(string $tokenHash): void;

    public function encerrarPorRefresh(string $refreshHash, DateTimeImmutable $agora): bool;
}
