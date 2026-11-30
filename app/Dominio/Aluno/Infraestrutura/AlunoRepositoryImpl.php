<?php

namespace App\Dominio\Aluno\Infraestrutura;

use App\Dominio\Aluno\Contratos\AlunoRepositorio;
use App\Dominio\Aluno\Entidades\Aluno;
use App\Dominio\Aluno\Entidades\Plano;
use App\Dominio\Aluno\Entidades\Faixa;
use App\Dominio\Aluno\Entidades\Nivel;
use App\Dominio\Aluno\Entidades\StatusAluno;
use App\Dominio\ObjetoDeValor\Cpf;
use App\Dominio\ObjetoDeValor\Email;
use App\Dominio\ObjetoDeValor\Telefone;
use App\Models\Aluno as AlunoModel;

class AlunoRepositoryImpl implements AlunoRepositorio
{
    public function salvar(Aluno $aluno): void
    {
        $model = new AlunoModel();
        $model->uid = $aluno->getUid();
        $model->nome_completo = $aluno->getNomeCompleto();
        $model->cpf = $aluno->getCpf()->__toString();
        $model->data_nascimento = $this->data($aluno->getDataNascimento());
        $model->email = $aluno->getEmail()->__toString();
        $model->telefone = $aluno->getTelefone()->__toString();
        $model->cep = $aluno->getCep();
        $model->rua = $aluno->getRua();
        $model->numero = $aluno->getNumero();
        $model->cidade = $aluno->getCidade();
        $model->nome_emergencia = $aluno->getNomeEmergencia();
        $model->telefone_emergencia = $aluno->getTelefoneEmergencia()->__toString();
        $model->plano = $aluno->getPlano()->getValor();
        $model->nome_turma = $aluno->getNomeTurma();
        $model->faixa = $aluno->getFaixa()->getValor();
        $model->nivel = $aluno->getNivel()->getValor();
        $model->status = $aluno->getStatus()->getValor();
        $model->data_inicio = $this->data($aluno->getDataInicio());
        $model->dia_vencimento = $aluno->getDiaVencimento();
        $model->notas_lesao = $aluno->getNotasLesao();
        $model->certificado_medico = $aluno->getCertificadoMedico();
        $model->data_ultimo_treinamento = $aluno->getDataUltimoTreinamento() ?: null;
        $model->save();

        $aluno->setId($model->id);
    }

    public function buscarPorId(int $id): ?Aluno
    {
        $model = AlunoModel::find($id);
        if (!$model) {
            return null;
        }
        return $this->mapperModelParaEntidade($model);
    }

    public function buscarPorUid(string $uid): ?Aluno
    {
        $model = AlunoModel::where('uid', $uid)->first();
        if (!$model) {
            return null;
        }
        return $this->mapperModelParaEntidade($model);
    }

    public function buscarPorCpf(string $cpf): ?Aluno
    {
        $cpf = preg_replace('/\D/', '', $cpf) ?? '';
        $model = AlunoModel::where('cpf', $cpf)->first();
        if (!$model) {
            return null;
        }

        return $this->mapperModelParaEntidade($model);
    }

    public function buscarPorEmail(string $email): ?Aluno
    {
        $model = AlunoModel::whereRaw('lower(email) = ?', [mb_strtolower(trim($email))])->first();
        if (!$model) {
            return null;
        }

        return $this->mapperModelParaEntidade($model);
    }

    public function buscarTodos(int $page = 1, int $pageSize = 10, ?string $filtro = null): array
    {
        $query = AlunoModel::query();

        if ($filtro) {
            $query->where(function ($q) use ($filtro) {
                $q->where('nome_completo', 'like', "%{$filtro}%")
                  ->orWhere('cpf', 'like', "%{$filtro}%")
                  ->orWhere('email', 'like', "%{$filtro}%");
            });
        }

        $skip = ($page - 1) * $pageSize;
        $models = $query->skip($skip)->take($pageSize)->get();

        return $models->map(fn($model) => $this->mapperModelParaEntidade($model))->toArray();
    }

    public function atualizar(Aluno $aluno): void
    {
        $model = AlunoModel::findOrFail($aluno->getId());
        $model->nome_completo = $aluno->getNomeCompleto();
        $model->data_nascimento = $this->data($aluno->getDataNascimento());
        $model->email = $aluno->getEmail()->__toString();
        $model->telefone = $aluno->getTelefone()->__toString();
        $model->cep = $aluno->getCep();
        $model->rua = $aluno->getRua();
        $model->numero = $aluno->getNumero();
        $model->cidade = $aluno->getCidade();
        $model->nome_emergencia = $aluno->getNomeEmergencia();
        $model->telefone_emergencia = $aluno->getTelefoneEmergencia()->__toString();
        $model->plano = $aluno->getPlano()->getValor();
        $model->nome_turma = $aluno->getNomeTurma();
        $model->faixa = $aluno->getFaixa()->getValor();
        $model->nivel = $aluno->getNivel()->getValor();
        $model->status = $aluno->getStatus()->getValor();
        $model->dia_vencimento = $aluno->getDiaVencimento();
        $model->notas_lesao = $aluno->getNotasLesao();
        $model->certificado_medico = $aluno->getCertificadoMedico();
        $model->data_ultimo_treinamento = $aluno->getDataUltimoTreinamento() ?: null;
        $model->updated_at = now();
        $model->save();
    }

    public function deletar(int $id): void
    {
        $model = AlunoModel::findOrFail($id);
        $model->delete();
    }

    public function contar(?string $filtro = null): int
    {
        $query = AlunoModel::query();

        if ($filtro) {
            $query->where(function ($q) use ($filtro) {
                $q->where('nome_completo', 'like', "%{$filtro}%")
                  ->orWhere('cpf', 'like', "%{$filtro}%")
                  ->orWhere('email', 'like', "%{$filtro}%");
            });
        }

        return $query->count();
    }

    private function mapperModelParaEntidade(AlunoModel $model): Aluno
    {
        $cpf = new Cpf($model->cpf);
        $email = new Email($model->email);
        $telefone = new Telefone($model->telefone);
        $telefoneEmergencia = new Telefone($model->telefone_emergencia);
        $plano = Plano::criar($model->plano);
        $faixa = Faixa::criar($model->faixa);
        $nivel = Nivel::criar($model->nivel);
        $status = StatusAluno::criar($model->status);

        $aluno = Aluno::registrar(
            uid: $model->uid,
            nomeCompleto: $model->nome_completo,
            cpf: $cpf,
            dataNascimento: $this->data($model->data_nascimento),
            email: $email,
            telefone: $telefone,
            cep: $model->cep,
            rua: $model->rua,
            numero: (string) $model->numero,
            cidade: $model->cidade,
            nomeEmergencia: $model->nome_emergencia,
            telefoneEmergencia: $telefoneEmergencia,
            plano: $plano,
            nomeTurma: $model->nome_turma,
            faixa: $faixa,
            nivel: $nivel,
            dataInicio: $this->data($model->data_inicio),
            diaVencimento: (int) $model->dia_vencimento,
            notasLesao: $model->notas_lesao ?? '',
            certificadoMedico: (bool) ($model->certificado_medico ?? false)
        );

        $criacao = $model->created_at instanceof \DateTimeInterface
            ? \DateTime::createFromInterface($model->created_at)
            : new \DateTime((string) ($model->created_at ?: 'now'));
        $atualizacao = $model->updated_at instanceof \DateTimeInterface
            ? \DateTime::createFromInterface($model->updated_at)
            : ($model->updated_at ? new \DateTime((string) $model->updated_at) : null);

        $aluno->reidratar(
            id: (int) $model->id,
            status: $status,
            dataUltimoTreinamento: $model->data_ultimo_treinamento ? $this->data($model->data_ultimo_treinamento) : '',
            dataCriacao: $criacao,
            dataAtualizacao: $atualizacao,
        );

        return $aluno;
    }

    private function data(mixed $valor): string
    {
        if ($valor instanceof \DateTimeInterface) {
            return $valor->format('Y-m-d');
        }

        return substr((string) $valor, 0, 10);
    }
}
