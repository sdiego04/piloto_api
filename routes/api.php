<?php

declare(strict_types=1);

use App\Dominio\Usuario\Application\UsuarioAutenticado;
use App\Http\Controllers\api\v1\AlunoController;
use App\Http\Controllers\api\v1\ContratoController;
use App\Http\Controllers\api\v1\FinanceiroController;
use App\Http\Controllers\api\v1\GatewayPagamentoController;
use App\Http\Controllers\api\v1\GraduacaoController;
use App\Http\Controllers\api\v1\TurmaController;
use App\Http\Controllers\api\v1\UsuarioController;
use App\Http\Controllers\Autenticacao\ControladorAutenticacao;
use App\Http\Middleware\AutenticarUsuario;
use App\Http\Middleware\AutorizarUsuarioDaAcademia;
use App\Http\Middleware\ExigirAdministrador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::group(['prefix' => 'v1'], function () {
    Route::post('usuarios', [UsuarioController::class, 'store']);

    Route::middleware('throttle:10,1')->group(function (): void {
        Route::post('autenticacao/registrar', [ControladorAutenticacao::class, 'registrar']);
        Route::post('autenticacao/login', [ControladorAutenticacao::class, 'login']);
        Route::post('autenticacao/renovar', [ControladorAutenticacao::class, 'renovar']);
        Route::post('autenticacao/logout', [ControladorAutenticacao::class, 'logout']);
    });

    Route::middleware(AutenticarUsuario::class)->group(function (): void {
        Route::get('perfil', function (Request $request) {
            $usuario = $request->attributes->get('usuarioAutenticado');
            abort_unless($usuario instanceof UsuarioAutenticado, 401);

            return response()->json(['administrador' => $usuario->administrador]);
        });
        Route::get('usuarios/{id}', [UsuarioController::class, 'index'])
            ->middleware(AutorizarUsuarioDaAcademia::class);
        Route::get('alunos', [AlunoController::class, 'index']);
        Route::post('alunos', [AlunoController::class, 'store']);
        Route::get('financeiro/visao-geral', [FinanceiroController::class, 'visaoGeral']);
        Route::post('financeiro/mensalidades', [FinanceiroController::class, 'criarMensalidade']);
        Route::post('financeiro/mensalidades/{id}/receber', [FinanceiroController::class, 'receberMensalidade']);
        Route::post('financeiro/lancamentos', [FinanceiroController::class, 'criarLancamento']);
        Route::get('configuracoes/pagamentos', [GatewayPagamentoController::class, 'show']);
        Route::put('configuracoes/pagamentos', [GatewayPagamentoController::class, 'update']);
        Route::get('turmas/semana', [TurmaController::class, 'semana']);
        Route::get('turmas/alunos', [TurmaController::class, 'buscarAlunos']);
        Route::get('turmas/{id}/alunos', [TurmaController::class, 'alunos']);
        Route::get('turmas', [TurmaController::class, 'index']);
        Route::post('turmas', [TurmaController::class, 'store']);
        Route::put('turmas/{id}/presencas', [TurmaController::class, 'presenca']);
        Route::get('turmas/{id}', [TurmaController::class, 'show']);
        Route::put('turmas/{id}', [TurmaController::class, 'update']);
        Route::delete('turmas/{id}', [TurmaController::class, 'destroy']);
        Route::get('alunos/{id}/graduacoes', [GraduacaoController::class, 'index']);
        Route::get('alunos/{id}/contrato', [ContratoController::class, 'contratoAluno']);
        Route::post('alunos/{id}/graduacoes', [GraduacaoController::class, 'store']);
        Route::get('alunos/{id}', [AlunoController::class, 'show']);
        Route::put('alunos/{id}', [AlunoController::class, 'update']);
        Route::delete('alunos/{id}', [AlunoController::class, 'destroy']);
        Route::get('modelos-contrato', [ContratoController::class, 'index']);
        Route::middleware(ExigirAdministrador::class)->group(function (): void {
            Route::post('modelos-contrato', [ContratoController::class, 'store']);
            Route::put('modelos-contrato/{id}', [ContratoController::class, 'update']);
            Route::delete('modelos-contrato/{id}', [ContratoController::class, 'destroy']);
        });
    });
});
