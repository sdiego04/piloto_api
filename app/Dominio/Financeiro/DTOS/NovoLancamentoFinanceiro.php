<?php

declare(strict_types=1);

namespace App\Dominio\Financeiro\DTOS;

use App\Dominio\Financeiro\Entidades\TipoLancamento;

final readonly class NovoLancamentoFinanceiro
{
    public function __construct(
        public TipoLancamento $tipo,
        public string $descricao,
        public int $valorCentavos,
        public string $data,
    ) {}
}
