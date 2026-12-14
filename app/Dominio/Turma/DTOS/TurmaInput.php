<?php

declare(strict_types=1);

namespace App\Dominio\Turma\DTOS;

use App\Dominio\Turma\Entidades\NivelTurma;
use App\Dominio\Turma\ObjetoDeValor\HorarioTurma;

final readonly class TurmaInput
{
    /**
     * @param  list<HorarioTurma>  $horarios
     * @param  list<string>|null  $alunoIds  Null means the request did not change student links.
     */
    public function __construct(
        public string $nome,
        public NivelTurma $nivel,
        public string $professor,
        public array $horarios,
        public ?array $alunoIds = null,
    ) {}
}
