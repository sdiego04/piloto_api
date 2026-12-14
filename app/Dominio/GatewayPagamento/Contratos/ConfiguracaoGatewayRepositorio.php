<?php

declare(strict_types=1);

namespace App\Dominio\GatewayPagamento\Contratos;

use App\Dominio\GatewayPagamento\Entidades\ConfiguracaoGateway;

interface ConfiguracaoGatewayRepositorio
{
    public function obter(int $academiaId): ConfiguracaoGateway;

    public function salvar(ConfiguracaoGateway $configuracao): ConfiguracaoGateway;
}
