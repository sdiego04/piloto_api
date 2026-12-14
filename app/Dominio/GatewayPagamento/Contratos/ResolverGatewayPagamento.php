<?php

declare(strict_types=1);

namespace App\Dominio\GatewayPagamento\Contratos;

use App\Dominio\GatewayPagamento\Entidades\ProvedorGateway;

interface ResolverGatewayPagamento
{
    public function para(ProvedorGateway $provedor): GatewayPagamento;
}
