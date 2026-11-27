<?php

namespace App\Dominio\Prajied\ValueObjects;

use InvalidArgumentException;

class NomePrajied
{
    private string $nome;

    private function __construct(string $nome)
    {
        $nomeTrimado = trim($nome);

        if (empty($nomeTrimado)) {
            throw new InvalidArgumentException("Nome da prajied não pode estar vazio");
        }

        if (strlen($nomeTrimado) > 100) {
            throw new InvalidArgumentException("Nome da prajied não pode ter mais de 100 caracteres");
        }

        $this->nome = $nomeTrimado;
    }

    public static function criar(string $nome): self
    {
        return new self($nome);
    }

    public static function deBd(string $nome): self
    {
        $instance = new self('temp');
        $instance->nome = $nome;
        return $instance;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function __toString(): string
    {
        return $this->nome;
    }
}
