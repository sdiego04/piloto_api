<?php

declare(strict_types=1);

namespace App\Dominio\Aluno\Application\DTOS;

final readonly class AlunoDaTurma
{
    public function __construct(
        public string $id,
        public string $nome,
    ) {}
}
