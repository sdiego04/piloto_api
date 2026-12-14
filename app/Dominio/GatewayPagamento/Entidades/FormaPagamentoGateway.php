<?php

declare(strict_types=1);

namespace App\Dominio\GatewayPagamento\Entidades;

enum FormaPagamentoGateway: string
{
    case Pix = 'pix';
    case Cartao = 'card';
    case Boleto = 'boleto';
    case Dinheiro = 'cash';
}
