<?php

namespace App\Dominio\Aluno\Infraestrutura;

use App\Dominio\Aluno\DTOs\AlunoOutput;
use App\Dominio\Aluno\Entidades\Aluno;

class AlunoMapper
{
    public static function toOutput(Aluno $aluno): AlunoOutput
    {
        return new AlunoOutput(
            id: $aluno->getUid(),
            nomeCompleto: $aluno->getNomeCompleto(),
            cpf: $aluno->getCpf()->__toString(),
            dataNascimento: $aluno->getDataNascimento(),
            email: $aluno->getEmail()->__toString(),
            telefone: $aluno->getTelefone()->__toString(),
            cidade: $aluno->getCidade(),
            plano: $aluno->getPlano()->getValor(),
            faixa: $aluno->getFaixa()->getValor(),
            nivel: $aluno->getNivel()->getValor(),
            status: $aluno->getStatus()->getValor(),
            dataInicio: $aluno->getDataInicio(),
            dataUltimoTreinamento: $aluno->getDataUltimoTreinamento(),
            diaVencimento: $aluno->getDiaVencimento(),
            nomeEmergencia: $aluno->getNomeEmergencia(),
            telefoneEmergencia: $aluno->getTelefoneEmergencia()->__toString(),
            nomeTurma: $aluno->getNomeTurma(),
            cep: $aluno->getCep(),
            rua: $aluno->getRua(),
            numero: $aluno->getNumero(),
            notasLesao: $aluno->getNotasLesao(),
            certificadoMedico: $aluno->getCertificadoMedico(),
            dataCriacao: $aluno->getDataCriacao()?->format('Y-m-d H:i:s'),
            dataAtualizacao: $aluno->getDataAtualizacao()?->format('Y-m-d H:i:s'),
        );
    }

    public static function toWebResponse(Aluno $aluno): array
    {
        $output = self::toOutput($aluno);

        return [
            'id' => $output->id,
            'nomeCompleto' => $output->nomeCompleto,
            'cpf' => $output->cpf,
            'dataNascimento' => $output->dataNascimento,
            'email' => $output->email,
            'telefone' => $output->telefone,
            'cidade' => $output->cidade,
            'plano' => $output->plano,
            'faixa' => $output->faixa,
            'nivel' => $output->nivel,
            'status' => $output->status,
            'dataInicio' => $output->dataInicio,
            'dataUltimoTreinamento' => $output->dataUltimoTreinamento,
            'diaVencimento' => $output->diaVencimento,
            'nomeEmergencia' => $output->nomeEmergencia,
            'telefoneEmergencia' => $output->telefoneEmergencia,
            'nomeTurma' => $output->nomeTurma,
            'cep' => $output->cep,
            'rua' => $output->rua,
            'numero' => $output->numero,
            'notasLesao' => $output->notasLesao,
            'certificadoMedico' => $output->certificadoMedico,
            'dataCriacao' => $output->dataCriacao,
            'dataAtualizacao' => $output->dataAtualizacao,
        ];
    }
}
