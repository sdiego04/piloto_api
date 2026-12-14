<?php

declare(strict_types=1);

namespace App\Dominio\Aluno\Infraestrutura;

use App\Dominio\Aluno\Application\Consultas\AlunosDaTurma;
use App\Dominio\Aluno\Application\DTOS\AlunoDaTurma;
use App\Dominio\Aluno\Contratos\AlunoRepositorio;
use App\Dominio\Aluno\Entidades\Aluno;
use App\Dominio\Aluno\Entidades\Faixa;
use App\Dominio\Aluno\Entidades\Plano;
use App\Dominio\Aluno\Exceptions\AlunoDuplicado;
use App\Dominio\Aluno\ObjetoDeValor\Endereco;
use App\Dominio\Aluno\ObjetoDeValor\Responsavel;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use stdClass;

final class AlunoRepository implements AlunoRepositorio, AlunosDaTurma
{
    public function buscar(int $academiaId, string $id): ?Aluno
    {
        $model = AlunoModel::query()->where('academia_id', $academiaId)->where('uid', $id)->first();

        return $model === null ? null : $this->entidade($model, $this->responsavel($model));
    }

    public function listar(int $academiaId, int $pagina, int $porPagina): array
    {
        $query = AlunoModel::query()->where('academia_id', $academiaId);
        $total = $query->count();
        $models = $query->orderBy('id')->forPage($pagina, $porPagina)->get();
        $responsaveis = DB::table('responsaveis_alunos')->whereIn('aluno_id', $models->modelKeys())->get()->keyBy('aluno_id');

        return [
            'items' => $models->map(fn (AlunoModel $model): Aluno => $this->entidade($model, $responsaveis->get($model->id)))->all(),
            'total' => $total,
        ];
    }

    public function buscarPorNome(int $academiaId, string $nome, ?array $ids = null): array
    {
        if ($ids === []) {
            return [];
        }

        return AlunoModel::query()
            ->where('academia_id', $academiaId)
            ->where('nome_completo', 'like', "%{$nome}%")
            ->when($ids !== null, fn ($query) => $query->whereIn('uid', $ids))
            ->orderBy('nome_completo')
            ->limit(20)
            ->get()
            ->map(fn (AlunoModel $model): AlunoDaTurma => new AlunoDaTurma($model->uid, $model->nome_completo))
            ->all();
    }

    public function buscarPorIds(int $academiaId, array $ids): array
    {
        if ($ids === []) {
            return [];
        }

        return AlunoModel::query()
            ->where('academia_id', $academiaId)
            ->whereIn('uid', $ids)
            ->orderBy('nome_completo')
            ->get()
            ->map(fn (AlunoModel $model): AlunoDaTurma => new AlunoDaTurma($model->uid, $model->nome_completo))
            ->all();
    }

    public function duplicidades(int $academiaId, string $cpf, string $email, ?string $ignorarId): array
    {
        $query = AlunoModel::query()->where('academia_id', $academiaId);
        if ($ignorarId !== null) {
            $query->where('uid', '!=', $ignorarId);
        }

        $erros = [];
        if ((clone $query)->where('cpf', $cpf)->exists()) {
            $erros['cpf'] = ['CPF já cadastrado nesta academia.'];
        }
        if ((clone $query)->where('email', $email)->exists()) {
            $erros['email'] = ['E-mail já cadastrado nesta academia.'];
        }

        return $erros;
    }

    public function salvar(Aluno $aluno): Aluno
    {
        return DB::transaction(function () use ($aluno): Aluno {
            $model = $aluno->id === null
                ? new AlunoModel(['uid' => (string) Str::uuid(), 'academia_id' => $aluno->academiaId])
                : AlunoModel::query()->where('academia_id', $aluno->academiaId)->where('uid', $aluno->id)->firstOrFail();

            $model->fill([
                'nome_completo' => $aluno->nomeCompleto,
                'cpf' => $aluno->cpf,
                'data_nascimento' => $aluno->dataNascimento,
                'email' => $aluno->email,
                'telefone' => $aluno->telefone,
                'cep' => $aluno->endereco->cep,
                'rua' => $aluno->endereco->rua,
                'numero' => $aluno->endereco->numero,
                'cidade' => $aluno->endereco->cidade,
                'nome_emergencia' => $aluno->nomeEmergencia,
                'telefone_emergencia' => $aluno->telefoneEmergencia,
                'plano' => $aluno->plano->value,
                'nome_turma' => $aluno->nomeTurma,
                'status' => $aluno->status,
                'data_inicio' => $aluno->dataInicio,
                'dia_vencimento' => $aluno->diaVencimento,
                'notas_lesao' => $aluno->notasLesao,
                'certificado_medico' => $aluno->certificadoMedico,
                'data_ultimo_treinamento' => $aluno->dataUltimoTreinamento,
            ]);
            if ($aluno->id === null) {
                $model->fill(['faixa' => $aluno->faixa->value, 'nivel' => $aluno->faixa->nivel()]);
            }
            try {
                $model->save();
            } catch (QueryException $erro) {
                if (! in_array((string) $erro->getCode(), ['23000', '23505'], true)) {
                    throw $erro;
                }

                $duplicidades = $this->duplicidades($aluno->academiaId, $aluno->cpf, $aluno->email, $aluno->id);
                if ($duplicidades !== []) {
                    throw new AlunoDuplicado($duplicidades);
                }

                throw $erro;
            }

            if ($aluno->id === null) {
                DB::table('graduacoes')->insert([
                    'uid' => (string) Str::uuid(),
                    'aluno_id' => $model->id,
                    'faixa' => $aluno->faixa->value,
                    'grau' => null,
                    'data_graduacao' => null,
                    'origem' => 'cadastro',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            if ($aluno->responsavel !== null) {
                DB::table('responsaveis_alunos')->updateOrInsert(
                    ['aluno_id' => $model->id],
                    [...$aluno->responsavel->dados(), 'updated_at' => now()],
                );
            }

            return $this->entidade($model, $this->responsavel($model));
        });
    }

    public function excluir(int $academiaId, string $id): bool
    {
        return AlunoModel::query()->where('academia_id', $academiaId)->where('uid', $id)->delete() > 0;
    }

    private function responsavel(AlunoModel $model): ?stdClass
    {
        return DB::table('responsaveis_alunos')->where('aluno_id', $model->id)->first();
    }

    private function entidade(AlunoModel $model, ?stdClass $responsavel): Aluno
    {
        return new Aluno(
            id: $model->uid,
            academiaId: $model->academia_id,
            nomeCompleto: $model->nome_completo,
            cpf: $model->cpf,
            dataNascimento: $model->data_nascimento,
            email: $model->email,
            telefone: $model->telefone,
            endereco: new Endereco($model->cep, $model->rua, $model->numero, $model->cidade),
            nomeEmergencia: $model->nome_emergencia,
            telefoneEmergencia: $model->telefone_emergencia,
            plano: Plano::from($model->plano),
            nomeTurma: $model->nome_turma,
            faixa: Faixa::from($model->faixa),
            dataInicio: $model->data_inicio,
            diaVencimento: $model->dia_vencimento,
            notasLesao: $model->notas_lesao ?? '',
            certificadoMedico: $model->certificado_medico,
            status: $model->status,
            dataUltimoTreinamento: $model->data_ultimo_treinamento,
            responsavel: $responsavel === null ? null : new Responsavel(
                $responsavel->nome, $responsavel->cpf, $responsavel->telefone, $responsavel->email, $responsavel->parentesco,
            ),
        );
    }
}
