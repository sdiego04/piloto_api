<?php

declare(strict_types=1);

namespace App\Dominio\Turma\Infraestrutura;

use App\Dominio\Turma\Contratos\TurmaRepositorio;
use App\Dominio\Turma\Entidades\NivelTurma;
use App\Dominio\Turma\Entidades\Presenca;
use App\Dominio\Turma\Entidades\Turma;
use App\Dominio\Turma\ObjetoDeValor\HorarioTurma;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use stdClass;

final class TurmaRepository implements TurmaRepositorio
{
    public function listar(int $academiaId): array
    {
        return TurmaModel::query()->where('academia_id', $academiaId)->orderBy('nome')->get()
            ->map(fn (TurmaModel $model): Turma => $this->entidade($model))
            ->all();
    }

    public function buscar(int $academiaId, string $id): ?Turma
    {
        $model = TurmaModel::query()->where('academia_id', $academiaId)->where('uid', $id)->first();

        return $model === null ? null : $this->entidade($model);
    }

    public function existeNome(int $academiaId, string $nome, ?string $ignorarId = null): bool
    {
        $query = TurmaModel::query()->where('academia_id', $academiaId)->where('nome', $nome);
        if ($ignorarId !== null) {
            $query->where('uid', '!=', $ignorarId);
        }

        return $query->exists();
    }

    public function salvar(Turma $turma): Turma
    {
        return DB::transaction(function () use ($turma): Turma {
            $model = $turma->id === null
                ? new TurmaModel(['uid' => (string) Str::uuid(), 'academia_id' => $turma->academiaId])
                : TurmaModel::query()->where('academia_id', $turma->academiaId)->where('uid', $turma->id)->firstOrFail();
            $model->fill([
                'nome' => $turma->nome,
                'nivel' => $turma->nivel->value,
                'professor' => $turma->professor,
            ]);
            $model->save();
            DB::table('turma_horarios')->where('turma_id', $model->id)->delete();
            foreach ($turma->horarios as $horario) {
                DB::table('turma_horarios')->insert([
                    'turma_id' => $model->id,
                    'dia_semana' => $horario->diaSemana,
                    'inicio' => $horario->inicio,
                    'fim' => $horario->fim,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            DB::table('turma_alunos')->where('turma_id', $model->id)->delete();
            foreach ($turma->alunoIds as $alunoId) {
                DB::table('turma_alunos')->insert([
                    'turma_id' => $model->id,
                    'aluno_uid' => $alunoId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            return $this->entidade($model);
        });
    }

    public function excluir(int $academiaId, string $id): bool
    {
        return TurmaModel::query()->where('academia_id', $academiaId)->where('uid', $id)->delete() > 0;
    }

    public function presencasDaSemana(int $academiaId, string $inicio, string $fim): array
    {
        return DB::table('presencas_turmas')
            ->where('academia_id', $academiaId)
            ->whereBetween('data', [$inicio, $fim])
            ->get()
            ->map(fn (stdClass $registro): Presenca => new Presenca(
                $registro->turma_uid,
                $registro->aluno_uid,
                $registro->data,
                (bool) $registro->presente,
            ))
            ->all();
    }

    public function salvarPresenca(int $academiaId, Presenca $presenca): void
    {
        DB::table('presencas_turmas')->upsert([[
            'academia_id' => $academiaId,
            'turma_uid' => $presenca->turmaId,
            'aluno_uid' => $presenca->alunoId,
            'data' => $presenca->data,
            'presente' => $presenca->presente,
            'created_at' => now(),
            'updated_at' => now(),
        ]], ['turma_uid', 'data', 'aluno_uid'], ['presente', 'updated_at']);
    }

    private function entidade(TurmaModel $model): Turma
    {
        $horarios = DB::table('turma_horarios')
            ->where('turma_id', $model->id)
            ->orderBy('dia_semana')
            ->get()
            ->map(fn (stdClass $horario): HorarioTurma => new HorarioTurma(
                $horario->dia_semana,
                $horario->inicio,
                $horario->fim,
            ))
            ->all();
        $alunoIds = DB::table('turma_alunos')
            ->where('turma_id', $model->id)
            ->orderBy('aluno_uid')
            ->pluck('aluno_uid')
            ->all();

        return new Turma(
            id: $model->uid,
            academiaId: $model->academia_id,
            nome: $model->nome,
            nivel: NivelTurma::from($model->nivel),
            professor: $model->professor,
            horarios: $horarios,
            alunoIds: $alunoIds,
        );
    }
}
