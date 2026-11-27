<?php

namespace App\Dominio\Aluno\Entidades;

class StatusAluno
{
    private string $valor;

    private const STATUS_VALIDOS = ['active', 'overdue'];

    private function __construct(string $status)
    {
        if (!in_array($status, self::STATUS_VALIDOS)) {
            throw new \InvalidArgumentException("Status inválido: {$status}");
        }
        $this->valor = $status;
    }

    public static function criar(string $status): self
    {
        return new self($status);
    }

    public static function ativo(): self
    {
        return new self('active');
    }

    public static function vencido(): self
    {
        return new self('overdue');
    }

    public function __toString(): string
    {
        return $this->valor;
    }

    public function getValor(): string
    {
        return $this->valor;
    }

    public function equals(StatusAluno $outro): bool
    {
        return $this->valor === $outro->getValor();
    }

    public function isAtivo(): bool
    {
        return $this->valor === 'active';
    }

    public function isVencido(): bool
    {
        return $this->valor === 'overdue';
    }
}
