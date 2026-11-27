<?php

namespace App\Dominio\Usuario\DTOs;

readonly class CadastrarPessoaJuridicaInput
{
    public function __construct(
        public string $email,
        public string $cnpj,
        public string $razaoSocial,
        public string $nomeFantasia,
        public string $inscricaoEstadual
    ) {}
}