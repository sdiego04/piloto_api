<?php

declare(strict_types=1);

namespace App\Dominio\GatewayPagamento\DTOS;

final readonly class CobrancaGatewayCriada
{
    public function __construct(
        public string $idExterno,
        public ?string $urlPagamento,
        public ?string $pixCopiaECola,
    ) {}
}
