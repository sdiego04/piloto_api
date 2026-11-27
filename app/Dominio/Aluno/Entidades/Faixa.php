<?php

namespace App\Dominio\Aluno\Entidades;

class Faixa
{
    private string $valor;

    private const FAIXAS_VALIDAS = ['white', 'yellow', 'orange', 'green', 'blue', 'purple', 'brown', 'black'];

    private function __construct(string $faixa)
    {
        if (!in_array($faixa, self::FAIXAS_VALIDAS)) {
            throw new \InvalidArgumentException("Faixa inválida: {$faixa}");
        }
        $this->valor = $faixa;
    }

    public static function criar(string $faixa): self
    {
        return new self($faixa);
    }

    public function __toString(): string
    {
        return $this->valor;
    }

    public function getValor(): string
    {
        return $this->valor;
    }

    public function equals(Faixa $outro): bool
    {
        return $this->valor === $outro->getValor();
    }
}
