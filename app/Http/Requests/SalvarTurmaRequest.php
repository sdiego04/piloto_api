<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Dominio\Turma\DTOS\TurmaInput;
use App\Dominio\Turma\Entidades\NivelTurma;
use App\Dominio\Turma\ObjetoDeValor\HorarioTurma;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class SalvarTurmaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'max:255'],
            'nivel' => ['required', Rule::enum(NivelTurma::class)],
            'professor' => ['required', 'string', 'max:255'],
            'horarios' => ['required', 'array', 'min:1', 'max:7'],
            'horarios.*' => ['required', 'array:diaSemana,inicio,fim'],
            'horarios.*.diaSemana' => ['required', 'integer', 'between:0,6', 'distinct:strict'],
            'horarios.*.inicio' => ['required', 'date_format:H:i'],
            'horarios.*.fim' => ['required', 'date_format:H:i'],
            'alunosIds' => ['sometimes', 'array', 'max:200'],
            'alunosIds.*' => ['required', 'uuid', 'distinct:strict'],
        ];
    }

    public function inputDto(): TurmaInput
    {
        $dados = $this->validated();

        return new TurmaInput(
            nome: trim($dados['nome']),
            nivel: NivelTurma::from($dados['nivel']),
            professor: trim($dados['professor']),
            horarios: array_map(
                static fn (array $horario): HorarioTurma => new HorarioTurma(
                    (int) $horario['diaSemana'],
                    $horario['inicio'],
                    $horario['fim'],
                ),
                $dados['horarios'],
            ),
            alunoIds: array_key_exists('alunosIds', $dados) ? array_values($dados['alunosIds']) : null,
        );
    }
}
