<?php

declare(strict_types=1);

namespace App\Dominio\Aluno\Application\Consultas;

use App\Dominio\Aluno\Application\DTOS\AlunoDaTurma;

interface AlunosDaTurma
{
    /** @return list<AlunoDaTurma> */
    /** @param list<string>|null $ids */
    public function buscarPorNome(int $academiaId, string $nome, ?array $ids = null): array;

    /** @param list<string> $ids
     * @return list<AlunoDaTurma>
     */
    public function buscarPorIds(int $academiaId, array $ids): array;
}
