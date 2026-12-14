<?php

declare(strict_types=1);

namespace App\Http\Controllers\api\v1;

use App\Dominio\GatewayPagamento\Entidades\ConfiguracaoGateway;
use App\Dominio\GatewayPagamento\Entidades\MetodoPagamentoConfigurado;
use App\Dominio\GatewayPagamento\Servicos\GatewayPagamentoApplicationService;
use App\Dominio\Usuario\Application\UsuarioAutenticado;
use App\Http\Requests\SalvarConfiguracaoGatewayRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use LogicException;

final readonly class GatewayPagamentoController
{
    public function __construct(private GatewayPagamentoApplicationService $gateways) {}

    public function show(Request $request): JsonResponse
    {
        return response()->json([
            'data' => $this->paraApi($this->gateways->obterConfiguracao($this->academiaId($request))),
        ]);
    }

    public function update(SalvarConfiguracaoGatewayRequest $request): JsonResponse
    {
        return response()->json([
            'data' => $this->paraApi($this->gateways->salvarConfiguracao(
                $request->configuracao($this->academiaId($request)),
            )),
        ]);
    }

    /** @return array<string, mixed> */
    private function paraApi(ConfiguracaoGateway $configuracao): array
    {
        return [
            'provider' => $configuracao->provedor?->value ?? '',
            'account' => $configuracao->conta,
            'methods' => array_map(
                static fn (MetodoPagamentoConfigurado $metodo): array => [
                    'id' => $metodo->id->value,
                    'enabled' => $metodo->enabled,
                ],
                $configuracao->metodos,
            ),
            'automaticCharge' => $configuracao->cobrancaAutomatica,
            'reminder' => $configuracao->lembrete,
        ];
    }

    private function academiaId(Request $request): int
    {
        $usuario = $request->attributes->get('usuarioAutenticado');
        if (! $usuario instanceof UsuarioAutenticado || $usuario->academiaId === null) {
            throw new LogicException('Usuário sem academia autenticada.');
        }

        return $usuario->academiaId;
    }
}
