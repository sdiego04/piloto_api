<?php

declare(strict_types=1);

namespace App\Dominio\GatewayPagamento\Servicos;

use App\Dominio\GatewayPagamento\Contratos\ConfiguracaoGatewayRepositorio;
use App\Dominio\GatewayPagamento\Entidades\ConfiguracaoGateway;

final readonly class GatewayPagamentoApplicationService
{
    public function __construct(private ConfiguracaoGatewayRepositorio $configuracoes) {}

    public function obterConfiguracao(int $academiaId): ConfiguracaoGateway
    {
        return $this->configuracoes->obter($academiaId);
    }

    public function salvarConfiguracao(ConfiguracaoGateway $configuracao): ConfiguracaoGateway
    {
        return $this->configuracoes->salvar($configuracao);
    }
}
