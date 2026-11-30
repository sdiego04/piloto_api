<?php

namespace App\Dominio\ObjetoDeValor;

final class Uid
{
    private function __construct(private string $valor)
    {
    }

    public static function gerar(): self
    {
        return new self(hash('sha256', random_bytes(32)));
    }

    public static function valido(string $valor): bool
    {
        return preg_match('/\A[a-f0-9]{64}\z/', $valor) === 1;
    }

    public function __toString(): string
    {
        return $this->valor;
    }
}
