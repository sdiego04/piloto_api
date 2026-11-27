<?php

namespace App\Dominio\ObjetoDeValor;

readonly class PessoaFisica
{
    private Cpf $cpf;
    private string $primeiroNome;
    private string $sobrenome;
    private string $dataNascimento;

    public function __construct(Cpf $cpf, string $primeiroNome, string $sobrenome, string $dataNascimento)
    {
        $this->cpf = $cpf;
        $this->primeiroNome = $primeiroNome;
        $this->sobrenome = $sobrenome;
        $this->dataNascimento = $dataNascimento;
    }

    public function getCpf(): Cpf
    {
        return $this->cpf;
    }

    public function getPrimeiroNome(): string
    {
        return $this->primeiroNome;
    }

    public function getSobrenome(): string
    {
        return $this->sobrenome;
    }
    
    public function getDataNascimento(): string
    {
        return $this->dataNascimento;
    }
}