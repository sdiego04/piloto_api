<?php

declare(strict_types=1);

namespace App\Http\Controllers\api\v1;

use App\Dominio\Financeiro\Servicos\FinanceiroApplicationService;
use App\Dominio\Usuario\Application\UsuarioAutenticado;
use App\Http\Requests\CriarLancamentoFinanceiroRequest;
use App\Http\Requests\CriarMensalidadeRequest;
use App\Http\Requests\FinanceiroVisaoGeralRequest;
use App\Http\Requests\ReceberMensalidadeRequest;
use App\Http\Resources\LancamentoFinanceiroResource;
use App\Http\Resources\MensalidadeResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use LogicException;

final readonly class FinanceiroController
{
    public function __construct(private FinanceiroApplicationService $financeiro) {}

    public function visaoGeral(FinanceiroVisaoGeralRequest $request): JsonResponse
    {
        $mes = $request->validated('mes');

        return response()->json([
            'data' => $this->financeiro
                ->visaoGeral($this->academiaId($request), is_string($mes) ? $mes : null)
                ->toArray(),
        ]);
    }

    public function criarMensalidade(CriarMensalidadeRequest $request): JsonResponse
    {
        return (new MensalidadeResource($this->financeiro->criarMensalidade(
            $this->academiaId($request),
            $request->inputDto(),
        )))->response()->setStatusCode(201);
    }

    public function receberMensalidade(ReceberMensalidadeRequest $request, string $id): JsonResponse
    {
        $mensalidade = $this->financeiro->registrarPagamentoEmDinheiro(
            $this->academiaId($request),
            $id,
            $request->dataPagamento(),
        );
        abort_if($mensalidade === null, 404, 'Mensalidade não encontrada.');

        return (new MensalidadeResource($mensalidade))->response();
    }

    public function criarLancamento(CriarLancamentoFinanceiroRequest $request): JsonResponse
    {
        return (new LancamentoFinanceiroResource($this->financeiro->criarLancamento(
            $this->academiaId($request),
            $request->inputDto(),
        )))->response()->setStatusCode(201);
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
