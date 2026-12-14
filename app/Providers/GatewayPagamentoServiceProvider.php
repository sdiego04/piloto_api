<?php

declare(strict_types=1);

namespace App\Providers;

use App\Dominio\GatewayPagamento\Contratos\ConfiguracaoGatewayRepositorio;
use App\Dominio\GatewayPagamento\Contratos\ResolverGatewayPagamento;
use App\Dominio\GatewayPagamento\Infraestrutura\ConfiguracaoGatewayRepository;
use App\Dominio\GatewayPagamento\Infraestrutura\GatewayPagamentoResolver;
use Illuminate\Support\ServiceProvider;

final class GatewayPagamentoServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ConfiguracaoGatewayRepositorio::class, ConfiguracaoGatewayRepository::class);
        $this->app->bind(
            ResolverGatewayPagamento::class,
            fn ($app): ResolverGatewayPagamento => new GatewayPagamentoResolver(
                $app->tagged('gateway.pagamento.drivers'),
            ),
        );
    }
}
