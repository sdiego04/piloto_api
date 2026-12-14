<?php

declare(strict_types=1);

namespace App\Dominio\Financeiro\DTOS;

use App\Dominio\Financeiro\Entidades\FormaPagamento;

final readonly class NovaMensalidade
{
    public function __construct(
        public string $alunoId,
        public string $competencia,
        public string $dataVencimento,
        public int $valorCentavos,
        public FormaPagamento $formaPagamento,
    ) {}
}
