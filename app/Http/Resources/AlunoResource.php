<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Dominio\Aluno\Entidades\Aluno;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Aluno */
final class AlunoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nomeCompleto' => $this->nomeCompleto,
            'cpf' => $this->cpf,
            'dataNascimento' => $this->dataNascimento,
            'email' => $this->email,
            'telefone' => $this->telefone,
            'cep' => $this->endereco->cep,
            'rua' => $this->endereco->rua,
            'numero' => $this->endereco->numero,
            'cidade' => $this->endereco->cidade,
            'nomeEmergencia' => $this->nomeEmergencia,
            'telefoneEmergencia' => $this->telefoneEmergencia,
            'plano' => $this->plano->value,
            'nomeTurma' => $this->nomeTurma,
            'faixa' => $this->faixa->value,
            'nivel' => $this->faixa->nivel(),
            'status' => $this->status,
            'dataInicio' => $this->dataInicio,
            'diaVencimento' => $this->diaVencimento,
            'notasLesao' => $this->notasLesao,
            'certificadoMedico' => $this->certificadoMedico,
            'responsavel' => $this->responsavel?->dados(),
            'dataUltimoTreinamento' => $this->dataUltimoTreinamento ?? '',
        ];
    }
}
