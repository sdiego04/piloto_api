<?php

declare(strict_types=1);

namespace App\Dominio\Contrato\Application;

interface ContratosAluno
{
    /** @return array{id: string, modeloNome: string, conteudo: string, responsavel: ?array<string, string>}|null */
    public function buscar(int $academiaId, string $alunoId): ?array;

    /** @param array<string, string>|null $responsavel */
    public function vincular(int $academiaId, string $alunoId, string $modeloId, ?array $responsavel): void;
}
