<?php

namespace App\Dominio\Prajied\DTOS;

class ExameGraduacaoDTO
{
    public function __construct(
        public int $id,
        public int $alunoId,
        public int $prajiedAtualId,
        public int $prajiedProximaId,
        public string $dataExame,
        public string $horaExame,
        public string $status,
        public string $dataCriacao,
        public string $dataAtualizacao
    ) {}

    public static function fromArray(array $dados): self
    {
        return new self(
            $dados['id'] ?? 0,
            $dados['alunoId'],
            $dados['prajiedAtualId'],
            $dados['prajiedProximaId'],
            $dados['dataExame'],
            $dados['horaExame'],
            $dados['status'] ?? 'agendado',
            $dados['dataCriacao'] ?? '',
            $dados['dataAtualizacao'] ?? ''
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'alunoId' => $this->alunoId,
            'prajiedAtualId' => $this->prajiedAtualId,
            'prajiedProximaId' => $this->prajiedProximaId,
            'dataExame' => $this->dataExame,
            'horaExame' => $this->horaExame,
            'status' => $this->status,
            'dataCriacao' => $this->dataCriacao,
            'dataAtualizacao' => $this->dataAtualizacao,
        ];
    }
}
