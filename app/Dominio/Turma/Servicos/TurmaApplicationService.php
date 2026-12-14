<?php

declare(strict_types=1);

namespace App\Dominio\Turma\Servicos;

use App\Dominio\Aluno\Application\Consultas\AlunosDaTurma;
use App\Dominio\Aluno\Application\DTOS\AlunoDaTurma;
use App\Dominio\Turma\Contratos\TurmaRepositorio;
use App\Dominio\Turma\DTOS\TurmaInput;
use App\Dominio\Turma\Entidades\Presenca;
use App\Dominio\Turma\Entidades\Turma;
use App\Dominio\Turma\Exceptions\TurmaInvalida;
use App\Dominio\Turma\ObjetoDeValor\HorarioTurma;
use DateTimeImmutable;

final readonly class TurmaApplicationService
{
    private const DIAS = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];

    /** @var list<string> */
    private const HORAS = [
        '06:00', '07:00', '08:00', '09:00', '10:00', '11:00', '12:00', '13:00',
        '14:00', '15:00', '16:00', '17:00', '18:00', '19:00', '20:00', '21:00',
    ];

    public function __construct(
        private TurmaRepositorio $turmas,
        private AlunosDaTurma $alunos,
    ) {}

    /** @return list<Turma> */
    public function listar(int $academiaId): array
    {
        return $this->turmas->listar($academiaId);
    }

    public function buscar(int $academiaId, string $id): ?Turma
    {
        return $this->turmas->buscar($academiaId, $id);
    }

    /** @return list<AlunoDaTurma> */
    public function buscarAlunos(int $academiaId, string $nome, ?string $turmaId = null): array
    {
        if ($turmaId === null) {
            return $this->alunos->buscarPorNome($academiaId, $nome);
        }

        $turma = $this->turmas->buscar($academiaId, $turmaId);
        if ($turma === null) {
            return [];
        }

        return $this->alunos->buscarPorNome($academiaId, $nome, $turma->alunoIds);
    }

    /** @return list<AlunoDaTurma>|null */
    public function alunosVinculados(int $academiaId, string $turmaId): ?array
    {
        $turma = $this->turmas->buscar($academiaId, $turmaId);
        if ($turma === null) {
            return null;
        }

        return $this->alunos->buscarPorIds($academiaId, $turma->alunoIds);
    }

    public function cadastrar(int $academiaId, TurmaInput $input): Turma
    {
        $alunoIds = $input->alunoIds ?? [];
        $this->validarAlunos($academiaId, $alunoIds);
        if ($this->turmas->existeNome($academiaId, trim($input->nome))) {
            throw new TurmaInvalida('Já existe uma turma com este nome nesta academia.');
        }

        return $this->turmas->salvar($this->montar($academiaId, $input, alunoIds: $alunoIds));
    }

    public function atualizar(int $academiaId, string $id, TurmaInput $input): ?Turma
    {
        $anterior = $this->turmas->buscar($academiaId, $id);
        if ($anterior === null) {
            return null;
        }
        $alunoIds = $input->alunoIds ?? $anterior->alunoIds;
        $this->validarAlunos($academiaId, $alunoIds);
        if ($this->turmas->existeNome($academiaId, trim($input->nome), $id)) {
            throw new TurmaInvalida('Já existe uma turma com este nome nesta academia.');
        }

        return $this->turmas->salvar($this->montar($academiaId, $input, $id, $alunoIds));
    }

    public function excluir(int $academiaId, string $id): bool
    {
        $turma = $this->turmas->buscar($academiaId, $id);
        if ($turma === null) {
            return false;
        }
        if ($turma->alunoIds !== []) {
            throw new TurmaInvalida('Não é possível excluir uma turma que possui alunos vinculados.');
        }

        return $this->turmas->excluir($academiaId, $id);
    }

    /** @return array<string, mixed> */
    public function semana(int $academiaId, string $inicio): array
    {
        $segunda = new DateTimeImmutable($inicio);
        $fim = $segunda->modify('+5 days')->format('Y-m-d');
        $dias = [];
        $sessoes = [];
        $turmas = $this->turmas->listar($academiaId);
        $presencas = $this->turmas->presencasDaSemana($academiaId, $inicio, $fim);
        $mapaPresencas = [];
        $alunosPorTurma = [];
        foreach ($presencas as $presenca) {
            $mapaPresencas[$this->chavePresenca($presenca->turmaId, $presenca->data, $presenca->alunoId)] = $presenca->presente;
        }
        foreach ($turmas as $turma) {
            $alunosPorTurma[$turma->id ?? ''] = $this->alunos->buscarPorIds($academiaId, $turma->alunoIds);
        }

        for ($offset = 0; $offset < 6; $offset++) {
            $data = $segunda->modify("+{$offset} days");
            $iso = $data->format('Y-m-d');
            $diaSemana = (int) $data->format('w');
            $dias[] = [
                'iso' => $iso,
                'weekday' => self::DIAS[$diaSemana],
                'label' => $data->format('d/m'),
            ];
            foreach ($turmas as $turma) {
                foreach ($turma->horarios as $horario) {
                    if ($horario->diaSemana !== $diaSemana) {
                        continue;
                    }

                    $sessoes[] = [
                        'id' => "{$turma->id}-{$iso}",
                        'templateId' => $turma->id,
                        'name' => $turma->nome,
                        'level' => $turma->nivel->value,
                        'date' => $iso,
                        'startTime' => $horario->inicio,
                        'endTime' => $horario->fim,
                        'teacher' => $turma->professor,
                        'teacherShort' => explode(' ', trim($turma->professor))[0],
                        'students' => array_map(
                            fn (AlunoDaTurma $aluno): array => [
                                'id' => $aluno->id,
                                'name' => $aluno->nome,
                                'present' => $mapaPresencas[$this->chavePresenca($turma->id ?? '', $iso, $aluno->id)] ?? false,
                            ],
                            $alunosPorTurma[$turma->id ?? ''],
                        ),
                    ];
                }
            }
        }

        return [
            'today' => (new DateTimeImmutable('today'))->format('Y-m-d'),
            'weekStart' => $inicio,
            'days' => $dias,
            'hours' => self::HORAS,
            'sessions' => $sessoes,
        ];
    }

    public function registrarPresenca(
        int $academiaId,
        string $turmaId,
        string $data,
        string $alunoId,
        bool $presente,
    ): void {
        $turma = $this->turmas->buscar($academiaId, $turmaId);
        if ($turma === null) {
            throw new TurmaInvalida('Turma não encontrada nesta academia.');
        }
        $dataObjeto = new DateTimeImmutable($data);
        $diaSemana = (int) $dataObjeto->format('w');
        if (! in_array($diaSemana, array_map(
            static fn (HorarioTurma $horario): int => $horario->diaSemana,
            $turma->horarios,
        ), true)) {
            throw new TurmaInvalida('A turma não possui aula na data informada.');
        }

        if (! in_array($alunoId, $turma->alunoIds, true)) {
            throw new TurmaInvalida('O aluno não está vinculado a esta turma.');
        }

        $this->turmas->salvarPresenca(
            $academiaId,
            new Presenca($turmaId, $alunoId, $dataObjeto->format('Y-m-d'), $presente),
        );
    }

    /** @param list<string>|null $alunoIds */
    private function montar(int $academiaId, TurmaInput $input, ?string $id = null, ?array $alunoIds = null): Turma
    {
        return new Turma(
            id: $id,
            academiaId: $academiaId,
            nome: trim($input->nome),
            nivel: $input->nivel,
            professor: trim($input->professor),
            horarios: $input->horarios,
            alunoIds: $alunoIds ?? $input->alunoIds ?? [],
        );
    }

    /** @param list<string> $alunoIds */
    private function validarAlunos(int $academiaId, array $alunoIds): void
    {
        if (count($alunoIds) !== count($this->alunos->buscarPorIds($academiaId, $alunoIds))) {
            throw new TurmaInvalida('Um ou mais alunos não pertencem a esta academia.');
        }
    }

    private function chavePresenca(string $turmaId, string $data, string $alunoId): string
    {
        return "{$turmaId}|{$data}|{$alunoId}";
    }
}
