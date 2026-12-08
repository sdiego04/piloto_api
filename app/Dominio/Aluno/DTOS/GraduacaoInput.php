<?php

declare(strict_types=1);

namespace App\Dominio\Aluno\DTOS;

use App\Dominio\Aluno\Entidades\Faixa;

final readonly class GraduacaoInput
{
    public function __construct(
        public Faixa $faixa,
        public ?int $grau,
        public string $data,
        public ?string $observacoes,
    ) {}
}
