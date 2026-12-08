<?php

declare(strict_types=1);

namespace App\Dominio\Aluno\Entidades;

final readonly class Graduacao
{
    public function __construct(
        public string $id,
        public Faixa $faixa,
        public ?int $grau,
        public ?string $data,
        public ?string $observacoes,
        public string $origem,
    ) {}
}
