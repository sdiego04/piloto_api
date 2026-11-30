<?php

namespace App\Dominio\Autenticacao\ValueObjects;

class Senha
{
    private string $hash;

    private function __construct(string $senha)
    {
        if (strlen($senha) < 6) {
            throw new \InvalidArgumentException("Senha deve ter no mínimo 6 caracteres");
        }
        
        $this->hash = password_hash($senha, PASSWORD_BCRYPT);
    }

    public static function criar(string $senha): self
    {
        return new self($senha);
    }

    public static function deBd(string $hash): self
    {
        $instance = (new \ReflectionClass(self::class))->newInstanceWithoutConstructor();
        $instance->hash = $hash;
        return $instance;
    }

    public function verificar(string $senha): bool
    {
        return password_verify($senha, $this->hash);
    }

    public function getHash(): string
    {
        return $this->hash;
    }

    public function __toString(): string
    {
        return $this->hash;
    }
}
