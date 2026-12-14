<?php

declare(strict_types=1);

namespace App\Dominio\Aluno\Application\Consultas;

use App\Dominio\Aluno\Application\DTOS\AlunoDaTurma;

interface AlunosDaTurma
{
    /** @return list<AlunoDaTurma> */
    public function listarDaTurma(int $academiaId, string $nomeTurma): array;
}
