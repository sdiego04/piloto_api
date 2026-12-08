<?php

declare(strict_types=1);

namespace App\Dominio\Academia\DTOS;

final readonly class CadastrarAcademiaInput
{
    public function __construct(
        public string $nomeAcademia,
        public string $nomeUsuario,
        public string $email,
        public string $tipoPessoa,
        public string $documento,
        public string $senha,
    ) {}
}
