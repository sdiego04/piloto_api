<?php

declare(strict_types=1);

namespace App\Dominio\Turma\Entidades;

use App\Dominio\Turma\Exceptions\TurmaInvalida;
use App\Dominio\Turma\ObjetoDeValor\HorarioTurma;

final readonly class Turma
{
    /** @param list<HorarioTurma> $horarios */
    public function __construct(
        public ?string $id,
        public int $academiaId,
        public string $nome,
        public NivelTurma $nivel,
        public string $professor,
        public array $horarios,
    ) {
        if (trim($nome) === '' || trim($professor) === '' || $horarios === []) {
            throw new TurmaInvalida('Informe o nome, o professor e ao menos um horário para a turma.');
        }
        foreach ($horarios as $horario) {
            if (! $horario instanceof HorarioTurma) {
                throw new TurmaInvalida('A turma possui um horário inválido.');
            }
        }
        if (count($horarios) !== count(array_unique(array_map(
            static fn (HorarioTurma $horario): int => $horario->diaSemana,
            $horarios,
        )))) {
            throw new TurmaInvalida('A turma não pode ter mais de um horário no mesmo dia.');
        }
    }
}
