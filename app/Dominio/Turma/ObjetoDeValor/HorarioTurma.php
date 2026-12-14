<?php

declare(strict_types=1);

namespace App\Dominio\Turma\ObjetoDeValor;

use App\Dominio\Turma\Exceptions\TurmaInvalida;
use DateTimeImmutable;

final readonly class HorarioTurma
{
    public function __construct(
        public int $diaSemana,
        public string $inicio,
        public string $fim,
    ) {
        $inicioValido = DateTimeImmutable::createFromFormat('!H:i', $inicio);
        $fimValido = DateTimeImmutable::createFromFormat('!H:i', $fim);
        if (
            $diaSemana < 0
            || $diaSemana > 6
            || $inicioValido === false
            || $inicioValido->format('H:i') !== $inicio
            || $fimValido === false
            || $fimValido->format('H:i') !== $fim
            || $fimValido <= $inicioValido
        ) {
            throw new TurmaInvalida('Informe um dia da semana e um intervalo de horário válidos.');
        }
    }
}
