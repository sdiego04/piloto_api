<?php

namespace App\Dominio\Autenticacao\ValueObjects;

use DateTime;
use DateInterval;

class RefreshToken
{
    private string $valor;
    private DateTime $dataExpiracao;
    private bool $revogado;

    private function __construct(string $valor, DateTime $dataExpiracao, bool $revogado = false)
    {
        if (empty($valor)) {
            throw new \InvalidArgumentException("Refresh token não pode ser vazio");
        }

        $this->valor = $valor;
        $this->dataExpiracao = $dataExpiracao;
        $this->revogado = $revogado;
    }

    public static function gerar(): self
    {
        $token = bin2hex(random_bytes(32));
        $dataExpiracao = new DateTime();
        $dataExpiracao->add(new DateInterval('P7D')); // 7 dias

        return new self($token, $dataExpiracao);
    }

    public static function deBd(string $valor, string $dataExpiracao, bool $revogado = false): self
    {
        return new self($valor, new DateTime($dataExpiracao), $revogado);
    }

    public function getValor(): string
    {
        return $this->valor;
    }

    public function getDataExpiracao(): DateTime
    {
        return $this->dataExpiracao;
    }

    public function isRevogado(): bool
    {
        return $this->revogado;
    }

    public function revogar(): void
    {
        $this->revogado = true;
    }

    public function estaExpirado(): bool
    {
        return new DateTime() > $this->dataExpiracao;
    }

    public function estaValido(): bool
    {
        return !$this->estaExpirado() && !$this->revogado;
    }

    public function __toString(): string
    {
        return $this->valor;
    }
}
