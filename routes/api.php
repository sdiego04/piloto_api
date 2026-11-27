<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::group(['prefix' => 'v1'], function () {
    // Rotas de Autenticação (Login) - Públicas
    Route::post('login', [\App\Http\Controllers\api\v1\Login::class, 'login']);
    Route::post('recuperar-senha', [\App\Http\Controllers\api\v1\Login::class, 'solicitarRecuperacaoSenha']);
    Route::post('validar-token-recuperacao', [\App\Http\Controllers\api\v1\Login::class, 'validarTokenRecuperacao']);
    Route::post('redefinir-senha', [\App\Http\Controllers\api\v1\Login::class, 'redefinirSenha']);

    // Rotas de Autenticação (Login) - Protegidas
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [\App\Http\Controllers\api\v1\Login::class, 'logout']);
        Route::get('me', [\App\Http\Controllers\api\v1\Login::class, 'me']);
        Route::post('alterar-senha', [\App\Http\Controllers\api\v1\Login::class, 'alterarSenha']);
        Route::post('renovar-token', [\App\Http\Controllers\api\v1\Login::class, 'renovarToken']);
        Route::post('revogar-todos-tokens', [\App\Http\Controllers\api\v1\Login::class, 'revogarTodosTokens']);
    });

    Route::post('usuarios', [\App\Http\Controllers\api\v1\UsuarioController::class, 'store']);
    Route::get('usuarios/{id}', [\App\Http\Controllers\api\v1\UsuarioController::class, 'index']);

    // Rotas de Alunos (CRUD)
    Route::get('alunos', [\App\Http\Controllers\api\v1\AlunoController::class, 'index']);
    Route::post('alunos', [\App\Http\Controllers\api\v1\AlunoController::class, 'store']);
    Route::get('alunos/{id}', [\App\Http\Controllers\api\v1\AlunoController::class, 'show']);
    Route::put('alunos/{id}', [\App\Http\Controllers\api\v1\AlunoController::class, 'update']);
    Route::delete('alunos/{id}', [\App\Http\Controllers\api\v1\AlunoController::class, 'destroy']);
    Route::post('alunos/{id}/treinamento', [\App\Http\Controllers\api\v1\AlunoController::class, 'registrarTreinamento']);

    // Rotas de Autenticação (CRUD)
    Route::post('autenticacao/registrar', [\App\Http\Controllers\Autenticacao\ControladorAutenticacao::class, 'registrar']);
    Route::post('autenticacao/login', [\App\Http\Controllers\Autenticacao\ControladorAutenticacao::class, 'login']);
    Route::get('autenticacao', [\App\Http\Controllers\Autenticacao\ControladorAutenticacao::class, 'listar']);
    Route::get('autenticacao/{id}', [\App\Http\Controllers\Autenticacao\ControladorAutenticacao::class, 'obter']);
    Route::get('autenticacao/usuario/{usuarioId}', [\App\Http\Controllers\Autenticacao\ControladorAutenticacao::class, 'obterPorUsuario']);
    Route::put('autenticacao/{id}/senha', [\App\Http\Controllers\Autenticacao\ControladorAutenticacao::class, 'alterarSenha']);
    Route::put('autenticacao/{id}/desativar', [\App\Http\Controllers\Autenticacao\ControladorAutenticacao::class, 'desativar']);
    Route::put('autenticacao/{id}/ativar', [\App\Http\Controllers\Autenticacao\ControladorAutenticacao::class, 'ativar']);
    Route::delete('autenticacao/{id}', [\App\Http\Controllers\Autenticacao\ControladorAutenticacao::class, 'deletar']);

    // Rotas de Prajied (CRUD)
    Route::get('prajied', [\App\Http\Controllers\Prajied\ControladorPrajied::class, 'listarPrajied']);
    Route::get('prajied/{id}', [\App\Http\Controllers\Prajied\ControladorPrajied::class, 'obterPrajied']);
    Route::post('prajied', [\App\Http\Controllers\Prajied\ControladorPrajied::class, 'criarPrajied']);
    Route::put('prajied/{id}/mover', [\App\Http\Controllers\Prajied\ControladorPrajied::class, 'moverPrajied']);
    Route::delete('prajied/{id}', [\App\Http\Controllers\Prajied\ControladorPrajied::class, 'deletarPrajied']);

    // Rotas de Exames de Graduação
    Route::get('prajied/exames/proximos', [\App\Http\Controllers\Prajied\ControladorPrajied::class, 'obterProximosExames']);
    Route::get('prajied/exames/{id}', [\App\Http\Controllers\Prajied\ControladorPrajied::class, 'obterExame']);
    Route::post('prajied/exames', [\App\Http\Controllers\Prajied\ControladorPrajied::class, 'agendarExame']);
    Route::put('prajied/exames/{id}/status', [\App\Http\Controllers\Prajied\ControladorPrajied::class, 'atualizarStatusExame']);
    Route::delete('prajied/exames/{id}', [\App\Http\Controllers\Prajied\ControladorPrajied::class, 'deletarExame']);
});
