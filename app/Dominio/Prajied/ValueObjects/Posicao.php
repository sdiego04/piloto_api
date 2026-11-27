<?php

namespace App\Dominio\Prajied\ValueObjects;

use InvalidArgumentException;

class Posicao
{
    private int $ordem;

    private function __construct(int $ordem)
    {
        if ($ordem < 0) {
            throw new InvalidArgumentException("Posição não pode ser negativa");
        }

        $this->ordem = $ordem;
    }

    public static function criar(int $ordem): self
    {
        return new self($ordem);
    }

    public static function deBd(int $ordem): self
    {
        return new self($ordem);
    }

    public function getOrdem(): int
    {
        return $this->ordem;
    }

    public function incrementar(): self
    {
        return new self($this->ordem + 1);
    }

    public function decrementar(): self
    {
        return new self($this->ordem - 1);
    }

    public function __toString(): string
    {
        return (string) $this->ordem;
    }
}
