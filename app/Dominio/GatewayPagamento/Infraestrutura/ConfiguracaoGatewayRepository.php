<?php

declare(strict_types=1);

namespace App\Dominio\GatewayPagamento\Infraestrutura;

use App\Dominio\GatewayPagamento\Contratos\ConfiguracaoGatewayRepositorio;
use App\Dominio\GatewayPagamento\Entidades\ConfiguracaoGateway;
use App\Dominio\GatewayPagamento\Entidades\FormaPagamentoGateway;
use App\Dominio\GatewayPagamento\Entidades\MetodoPagamentoConfigurado;
use App\Dominio\GatewayPagamento\Entidades\ProvedorGateway;
use Illuminate\Support\Facades\DB;
use JsonException;
use LogicException;
use stdClass;

final class ConfiguracaoGatewayRepository implements ConfiguracaoGatewayRepositorio
{
    public function obter(int $academiaId): ConfiguracaoGateway
    {
        $registro = DB::table('configuracoes_gateway')->where('academia_id', $academiaId)->first();
        if ($registro === null) {
            return ConfiguracaoGateway::padrao($academiaId);
        }

        return $this->entidade($registro);
    }

    public function salvar(ConfiguracaoGateway $configuracao): ConfiguracaoGateway
    {
        $existente = DB::table('configuracoes_gateway')
            ->where('academia_id', $configuracao->academiaId)
            ->exists();
        $dados = [
            'provedor' => $configuracao->provedor?->value,
            'conta' => trim($configuracao->conta),
            'metodos' => json_encode(
                array_map(
                    static fn (MetodoPagamentoConfigurado $metodo): array => [
                        'id' => $metodo->id->value,
                        'enabled' => $metodo->enabled,
                    ],
                    $configuracao->metodos,
                ),
                JSON_THROW_ON_ERROR,
            ),
            'cobranca_automatica' => $configuracao->cobrancaAutomatica,
            'lembrete' => $configuracao->lembrete,
            'updated_at' => now(),
        ];

        if ($existente) {
            DB::table('configuracoes_gateway')
                ->where('academia_id', $configuracao->academiaId)
                ->update($dados);
        } else {
            DB::table('configuracoes_gateway')->insert([
                'academia_id' => $configuracao->academiaId,
                ...$dados,
                'created_at' => now(),
            ]);
        }

        return $this->obter($configuracao->academiaId);
    }

    private function entidade(stdClass $registro): ConfiguracaoGateway
    {
        try {
            $metodos = json_decode($registro->metodos, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            throw new LogicException('A configuração de métodos do gateway está corrompida.', previous: $exception);
        }
        if (! is_array($metodos)) {
            throw new LogicException('A configuração de métodos do gateway não possui uma lista válida.');
        }

        return new ConfiguracaoGateway(
            academiaId: (int) $registro->academia_id,
            provedor: $registro->provedor === null ? null : ProvedorGateway::from($registro->provedor),
            conta: $registro->conta,
            metodos: array_map(
                static fn (array $metodo): MetodoPagamentoConfigurado => new MetodoPagamentoConfigurado(
                    FormaPagamentoGateway::from($metodo['id']),
                    (bool) $metodo['enabled'],
                ),
                $metodos,
            ),
            cobrancaAutomatica: (bool) $registro->cobranca_automatica,
            lembrete: (bool) $registro->lembrete,
        );
    }
}
