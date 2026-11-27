<?php

namespace App\Dominio\Prajied\DTOS;

class PrajiedDTO
{
    public function __construct(
        public int $id,
        public string $nome,
        public string $cor,
        public ?string $corSecundaria,
        public int $posicao,
        public int $totalAlunos,
        public string $dataCriacao,
        public string $dataAtualizacao,
        public bool $ativo
    ) {}

    public static function fromArray(array $dados): self
    {
        return new self(
            $dados['id'] ?? 0,
            $dados['nome'],
            $dados['cor'],
            $dados['corSecundaria'] ?? null,
            $dados['posicao'] ?? 0,
            $dados['totalAlunos'] ?? 0,
            $dados['dataCriacao'] ?? '',
            $dados['dataAtualizacao'] ?? '',
            $dados['ativo'] ?? true
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'nome' => $this->nome,
            'cor' => $this->cor,
            'corSecundaria' => $this->corSecundaria,
            'posicao' => $this->posicao,
            'totalAlunos' => $this->totalAlunos,
            'dataCriacao' => $this->dataCriacao,
            'dataAtualizacao' => $this->dataAtualizacao,
            'ativo' => $this->ativo,
        ];
    }
}
