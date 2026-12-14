<?php

declare(strict_types=1);

namespace App\Dominio\GatewayPagamento\Entidades;

use App\Dominio\GatewayPagamento\Exceptions\ConfiguracaoGatewayInvalida;

final readonly class ConfiguracaoGateway
{
    /**
     * @param  list<MetodoPagamentoConfigurado>  $metodos
     */
    public function __construct(
        public int $academiaId,
        public ?ProvedorGateway $provedor,
        public string $conta,
        public array $metodos,
        public bool $cobrancaAutomatica,
        public bool $lembrete,
    ) {
        if ($academiaId < 1 || ($provedor !== null && trim($conta) === '')) {
            throw new ConfiguracaoGatewayInvalida('Selecione uma conta para configurar o gateway.');
        }
        foreach ($metodos as $metodo) {
            if (! $metodo instanceof MetodoPagamentoConfigurado) {
                throw new ConfiguracaoGatewayInvalida('A configuração possui uma forma de pagamento inválida.');
            }
        }
        if (count($metodos) !== count(array_unique(array_map(
            static fn (MetodoPagamentoConfigurado $metodo): string => $metodo->id->value,
            $metodos,
        )))) {
            throw new ConfiguracaoGatewayInvalida('Uma forma de pagamento não pode ser configurada mais de uma vez.');
        }
    }

    public static function padrao(int $academiaId): self
    {
        return new self(
            academiaId: $academiaId,
            provedor: null,
            conta: '',
            metodos: [
                new MetodoPagamentoConfigurado(FormaPagamentoGateway::Pix, true),
                new MetodoPagamentoConfigurado(FormaPagamentoGateway::Cartao, true),
                new MetodoPagamentoConfigurado(FormaPagamentoGateway::Boleto, true),
                new MetodoPagamentoConfigurado(FormaPagamentoGateway::Dinheiro, false),
            ],
            cobrancaAutomatica: true,
            lembrete: true,
        );
    }
}
