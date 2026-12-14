<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Dominio\Turma\Entidades\Turma;
use App\Dominio\Turma\ObjetoDeValor\HorarioTurma;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Turma */
final class TurmaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nome' => $this->nome,
            'nivel' => $this->nivel->value,
            'professor' => $this->professor,
            'alunosIds' => $this->alunoIds,
            'horarios' => array_map(
                static fn (HorarioTurma $horario): array => [
                    'diaSemana' => $horario->diaSemana,
                    'inicio' => $horario->inicio,
                    'fim' => $horario->fim,
                ],
                $this->horarios,
            ),
        ];
    }
}
