<?php

namespace App\Dominio\ObjetoDeValor;

class Cnpj
{
    private string $cnpj;

    public function __construct(string $cnpj)
    {
        if(!$this->validarCnpj($cnpj)){
            throw new \InvalidArgumentException("CNPJ inválido");
        }
        $this->cnpj = $this->sanitizar($cnpj);
    }
    
    public function __toString(): string
    {
        return $this->cnpj;
    }

    public function validarCnpj($cnpj): bool
    {
        $cnpj = strtoupper(trim($cnpj));

        if (! preg_match('/\A(?:[A-Z0-9]{12}[0-9]{2}|[A-Z0-9]{2}\.[A-Z0-9]{3}\.[A-Z0-9]{3}\/[A-Z0-9]{4}-[0-9]{2})\z/', $cnpj)) {
            return false;
        }

        $cnpj = str_replace(['.', '/', '-'], '', $cnpj);

        if (preg_match('/\A([0-9])\1{13}\z/', $cnpj)) {
            return false;
        }

        for ($tamanho = 12; $tamanho <= 13; $tamanho++) {
            $soma = 0;

            for ($indice = 0; $indice < $tamanho; $indice++) {
                $peso = (($tamanho - $indice - 1) % 8) + 2;
                $soma += (ord($cnpj[$indice]) - 48) * $peso;
            }

            $resto = $soma % 11;
            $digito = $resto < 2 ? 0 : 11 - $resto;

            if ((int) $cnpj[$tamanho] !== $digito) {
                return false;
            }
        }

        return true;
    }

    public function sanitizar(string $cnpj): string
    {
        return str_replace(['.', '/', '-'], '', $cnpj);
    }
}