<?php

namespace App\Dominio\ObjetoDeValor;

class Email
{
    private string $email;

    public function __construct(string $email)
    {
        if(!$this->validarEmail($email)){
            throw new \InvalidArgumentException("Email inválido");
        }
        $this->email = $this->sanitizar($email);
    }

    public function __toString(): string
    {
        return $this->email;
    }

    public function sanitizar(string $email): string
    {
        return filter_var($email, FILTER_SANITIZE_EMAIL);
    }

    public function validarEmail(string $email): bool
    {
        $email = $this->sanitizar($email);
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
}