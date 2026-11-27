<?php

namespace App\Dominio\Autenticacao\DTOS;

class AutenticacaoDTO
{
    public function __construct(
        public int $id,
        public int $usuarioId,
        public ?string $token,
        public ?string $dataExpiracao,
        public string $dataCriacao,
        public string $dataAtualizacao,
        public bool $ativo
    ) {}

    public static function fromArray(array $dados): self
    {
        return new self(
            $dados['id'] ?? 0,
            $dados['usuarioId'],
            $dados['token'] ?? null,
            $dados['dataExpiracao'] ?? null,
            $dados['dataCriacao'] ?? '',
            $dados['dataAtualizacao'] ?? '',
            $dados['ativo'] ?? true
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'usuarioId' => $this->usuarioId,
            'token' => $this->token,
            'dataExpiracao' => $this->dataExpiracao,
            'dataCriacao' => $this->dataCriacao,
            'dataAtualizacao' => $this->dataAtualizacao,
            'ativo' => $this->ativo,
        ];
    }
}
