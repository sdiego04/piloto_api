<?php

declare(strict_types=1);

namespace App\Dominio\GatewayPagamento\Contratos;

use App\Dominio\GatewayPagamento\DTOS\CobrancaGatewayCriada;
use App\Dominio\GatewayPagamento\DTOS\CriarCobrancaGateway;
use App\Dominio\GatewayPagamento\Entidades\ProvedorGateway;

interface GatewayPagamento
{
    public function provedor(): ProvedorGateway;

    public function criarCobranca(CriarCobrancaGateway $cobranca): CobrancaGatewayCriada;
}
