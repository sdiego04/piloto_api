<?php

namespace App\Dominio\ObjetoDeValor;

class Telefone
{
    private string $telefone;

    public function __construct(string $telefone)
    {
        if(!$this->validarTelefone($telefone)){
            throw new \InvalidArgumentException("Telefone inválido");
        }
        $this->telefone = $this->sanitizar($telefone);
    }

    public function __toString(): string
    {
        return $this->telefone;
    }

    public function sanitizar(string $telefone): string
    {
        return preg_replace('/\D/', '', $telefone);
    }

    public function validarTelefone(string $telefone): bool
    {
        $telefone = $this->sanitizar($telefone);
        return preg_match('/^\d{10,11}$/', $telefone) === 1;
    }
}