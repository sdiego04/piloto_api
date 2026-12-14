<?php

declare(strict_types=1);

namespace App\Dominio\GatewayPagamento\DTOS;

use App\Dominio\GatewayPagamento\Entidades\FormaPagamentoGateway;

final readonly class CriarCobrancaGateway
{
    public function __construct(
        public string $referencia,
        public string $descricao,
        public int $valorCentavos,
        public FormaPagamentoGateway $formaPagamento,
        public string $nomePagador,
        public string $dataVencimento,
    ) {}
}
