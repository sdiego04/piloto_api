<?php

namespace App\Dominio\Prajied\ValueObjects;

use InvalidArgumentException;

class Cor
{
    private string $hex;

    private function __construct(string $hex)
    {
        if (!$this->validarHex($hex)) {
            throw new InvalidArgumentException("Cor deve ser um hexadecimal válido (ex: #db2777)");
        }

        $this->hex = $hex;
    }

    public static function criar(string $hex): self
    {
        return new self($hex);
    }

    public static function deBd(string $hex): self
    {
        $instance = new self('#000000'); // Bypass validation
        $instance->hex = $hex;
        return $instance;
    }

    public function getHex(): string
    {
        return $this->hex;
    }

    public function __toString(): string
    {
        return $this->hex;
    }

    private function validarHex(string $hex): bool
    {
        return preg_match('/^#[0-9A-Fa-f]{6}$/', $hex) === 1;
    }
}
