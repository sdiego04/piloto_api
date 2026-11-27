<?php

namespace App\Dominio\Aluno\Entidades;

class Nivel
{
    private string $valor;

    private const NIVEIS_VALIDOS = ['beginner', 'intermediate', 'advanced'];

    private function __construct(string $nivel)
    {
        if (!in_array($nivel, self::NIVEIS_VALIDOS)) {
            throw new \InvalidArgumentException("Nível inválido: {$nivel}");
        }
        $this->valor = $nivel;
    }

    public static function criar(string $nivel): self
    {
        return new self($nivel);
    }

    public function __toString(): string
    {
        return $this->valor;
    }

    public function getValor(): string
    {
        return $this->valor;
    }

    public function equals(Nivel $outro): bool
    {
        return $this->valor === $outro->getValor();
    }
}
