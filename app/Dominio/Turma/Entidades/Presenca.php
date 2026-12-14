<?php

declare(strict_types=1);

namespace App\Dominio\Turma\Entidades;

final readonly class Presenca
{
    public function __construct(
        public string $turmaId,
        public string $alunoId,
        public string $data,
        public bool $presente,
    ) {}
}
