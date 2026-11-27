<?php

namespace App\Dominio\Aluno\Entidades;

class Plano
{
    private string $valor;

    private const PLANOS_VALIDOS = ['mensal', 'trimestral', 'semestral'];

    private function __construct(string $plano)
    {
        if (!in_array($plano, self::PLANOS_VALIDOS)) {
            throw new \InvalidArgumentException("Plano inválido: {$plano}");
        }
        $this->valor = $plano;
    }

    public static function criar(string $plano): self
    {
        return new self($plano);
    }

    public function __toString(): string
    {
        return $this->valor;
    }

    public function getValor(): string
    {
        return $this->valor;
    }

    public function equals(Plano $outro): bool
    {
        return $this->valor === $outro->getValor();
    }
}
