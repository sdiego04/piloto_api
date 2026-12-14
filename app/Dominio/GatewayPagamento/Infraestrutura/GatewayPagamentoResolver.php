<?php

declare(strict_types=1);

namespace App\Dominio\GatewayPagamento\Infraestrutura;

use App\Dominio\GatewayPagamento\Contratos\GatewayPagamento;
use App\Dominio\GatewayPagamento\Contratos\ResolverGatewayPagamento;
use App\Dominio\GatewayPagamento\Entidades\ProvedorGateway;
use App\Dominio\GatewayPagamento\Exceptions\GatewayPagamentoIndisponivel;

final readonly class GatewayPagamentoResolver implements ResolverGatewayPagamento
{
    /** @param iterable<GatewayPagamento> $gateways */
    public function __construct(private iterable $gateways) {}

    public function para(ProvedorGateway $provedor): GatewayPagamento
    {
        foreach ($this->gateways as $gateway) {
            if ($gateway->provedor() === $provedor) {
                return $gateway;
            }
        }

        throw new GatewayPagamentoIndisponivel(
            "A integração com {$provedor->value} ainda não está configurada.",
        );
    }
}
