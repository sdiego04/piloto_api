<?php

declare(strict_types=1);

namespace App\Dominio\GatewayPagamento\Entidades;

final readonly class MetodoPagamentoConfigurado
{
    public function __construct(
        public FormaPagamentoGateway $id,
        public bool $enabled,
    ) {}
}
