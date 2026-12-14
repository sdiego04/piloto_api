<?php

declare(strict_types=1);

use App\Dominio\Aluno\Exceptions\AlunoDuplicado;
use App\Dominio\Aluno\Exceptions\CadastroInvalido;
use App\Dominio\Aluno\Exceptions\FaixaAlteradaForaDaGraduacao;
use App\Dominio\Aluno\Exceptions\GraduacaoInvalida;
use App\Dominio\Contrato\Exceptions\ContratoInvalido;
use App\Dominio\Financeiro\Exceptions\FinanceiroInvalido;
use App\Dominio\GatewayPagamento\Exceptions\ConfiguracaoGatewayInvalida;
use App\Dominio\GatewayPagamento\Exceptions\GatewayPagamentoIndisponivel;
use App\Dominio\Turma\Exceptions\TurmaInvalida;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\JsonResponse;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (AlunoDuplicado $erro): JsonResponse {
            return response()->json([
                'message' => $erro->getMessage(),
                'errors' => $erro->erros,
            ], 422);
        });
        $exceptions->render(function (FaixaAlteradaForaDaGraduacao $erro): JsonResponse {
            return response()->json(['message' => $erro->getMessage(), 'errors' => ['faixa' => [$erro->getMessage()]]], 422);
        });
        $exceptions->render(function (GraduacaoInvalida $erro): JsonResponse {
            return response()->json(['message' => $erro->getMessage()], 422);
        });
        $exceptions->render(function (CadastroInvalido|ContratoInvalido $erro): JsonResponse {
            return response()->json(['message' => $erro->getMessage()], 422);
        });
        $exceptions->render(function (TurmaInvalida $erro): JsonResponse {
            return response()->json(['message' => $erro->getMessage()], 422);
        });
        $exceptions->render(function (FinanceiroInvalido|ConfiguracaoGatewayInvalida $erro): JsonResponse {
            return response()->json(['message' => $erro->getMessage()], 422);
        });
        $exceptions->render(function (GatewayPagamentoIndisponivel $erro): JsonResponse {
            return response()->json(['message' => $erro->getMessage()], 503);
        });
    })->create();
