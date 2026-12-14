<?php

declare(strict_types=1);

namespace App\Dominio\GatewayPagamento\Entidades;

enum ProvedorGateway: string
{
    case Asaas = 'asaas';
    case MercadoPago = 'mercado-pago';
    case PagBank = 'pagbank';
}
