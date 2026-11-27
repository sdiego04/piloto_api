<?php

namespace App\Dominio\Usuario\DTOs;

readonly class CadastrarPessoaFisicaInput
{
    public function __construct(
        public string $email,
        public string $cpf,
        public string $nome,
        public string $dataNascimento,
        public string $sobrenome
    ) {}
}