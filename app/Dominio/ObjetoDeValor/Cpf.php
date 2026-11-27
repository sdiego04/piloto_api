<?php

namespace App\Dominio\ObjetoDeValor;

class Cpf
{
    private string $cpf;
    
    public function __construct(string $cpf)
    {
        if(!$this->validarCpf($cpf)){
            throw new \InvalidArgumentException("CPF inválido");
        }
        $this->cpf = $this->sanitizar($cpf);
    }
    
    public function __toString(): string
    {
        return $this->cpf;
    }

    public function sanitizar(string $cpf): string
    {
        return str_replace(['.', '-',], '', $cpf);
    }

    public function validarCpf(string $cpf): bool
    {
        $cpf = $this->sanitizar($cpf);

        if (strlen($cpf) !== 11 || preg_match('/\A([0-9])\1{10}\z/', $cpf)) {
            return false;
        }

        for ($tamanho = 9; $tamanho <= 10; $tamanho++) {
            $soma = 0;
            for ($indice = 0; $indice < $tamanho; $indice++) {
                $soma += (int) $cpf[$indice] * (($tamanho + 1) - $indice);
            }
            $resto = $soma % 11;
            $digito = $resto < 2 ? 0 : 11 - $resto;
            if ((int) $cpf[$tamanho] !== $digito) {
                return false;
            }
        }

        return true;
    }
}