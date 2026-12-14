<?php

declare(strict_types=1);

namespace App\Dominio\Turma\Contratos;

use App\Dominio\Turma\Entidades\Presenca;
use App\Dominio\Turma\Entidades\Turma;

interface TurmaRepositorio
{
    /** @return list<Turma> */
    public function listar(int $academiaId): array;

    public function buscar(int $academiaId, string $id): ?Turma;

    public function existeNome(int $academiaId, string $nome, ?string $ignorarId = null): bool;

    public function salvar(Turma $turma): Turma;

    public function excluir(int $academiaId, string $id): bool;

    /** @return list<Presenca> */
    public function presencasDaSemana(int $academiaId, string $inicio, string $fim): array;

    public function salvarPresenca(int $academiaId, Presenca $presenca): void;
}
