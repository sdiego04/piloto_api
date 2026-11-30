<?php

namespace App\Dominio\Autenticacao\DTOS;

class AutenticacaoDTO
{
    public function __construct(
        public int $id,
        public int $usuarioId,
        public ?string $token,
        public ?string $dataExpiracao,
        public ?string $refreshToken,
        public ?string $dataExpiracaoRefreshToken,
        public bool $refreshTokenRevogado,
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
            $dados['refreshToken'] ?? null,
            $dados['dataExpiracaoRefreshToken'] ?? null,
            $dados['refreshTokenRevogado'] ?? false,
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
            'refreshToken' => $this->refreshToken,
            'dataExpiracaoRefreshToken' => $this->dataExpiracaoRefreshToken,
            'refreshTokenRevogado' => $this->refreshTokenRevogado,
            'dataCriacao' => $this->dataCriacao,
            'dataAtualizacao' => $this->dataAtualizacao,
            'ativo' => $this->ativo,
        ];
    }
}
