<?php

namespace App\Dominio\Autenticacao\ValueObjects;

use DateTime;
use DateInterval;

class Token
{
    private string $valor;
    private DateTime $dataExpiracao;

    private function __construct(string $valor, DateTime $dataExpiracao)
    {
        if (empty($valor)) {
            throw new \InvalidArgumentException("Token não pode ser vazio");
        }

        $this->valor = $valor;
        $this->dataExpiracao = $dataExpiracao;
    }

    public static function gerar(): self
    {
        $token = bin2hex(random_bytes(32));
        $dataExpiracao = new DateTime();
        $dataExpiracao->add(new DateInterval('PT15M')); // 15 minutos

        return new self($token, $dataExpiracao);
    }

    public static function deBd(string $valor, string $dataExpiracao): self
    {
        return new self($valor, new DateTime($dataExpiracao));
    }

    public function getValor(): string
    {
        return $this->valor;
    }

    public function getDataExpiracao(): DateTime
    {
        return $this->dataExpiracao;
    }

    public function estaExpirado(): bool
    {
        return new DateTime() > $this->dataExpiracao;
    }

    public function __toString(): string
    {
        return $this->valor;
    }
}
