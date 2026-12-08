<?php

declare(strict_types=1);

use App\Http\Controllers\api\v1\AlunoController;
use App\Http\Controllers\api\v1\GraduacaoController;
use App\Http\Controllers\api\v1\UsuarioController;
use App\Http\Controllers\Autenticacao\ControladorAutenticacao;
use App\Http\Middleware\AutenticarUsuario;
use App\Http\Middleware\AutorizarUsuarioDaAcademia;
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
        Route::get('usuarios/{id}', [UsuarioController::class, 'index'])
            ->middleware(AutorizarUsuarioDaAcademia::class);
        Route::get('alunos', [AlunoController::class, 'index']);
        Route::post('alunos', [AlunoController::class, 'store']);
        Route::get('alunos/{id}/graduacoes', [GraduacaoController::class, 'index']);
        Route::post('alunos/{id}/graduacoes', [GraduacaoController::class, 'store']);
        Route::get('alunos/{id}', [AlunoController::class, 'show']);
        Route::put('alunos/{id}', [AlunoController::class, 'update']);
        Route::delete('alunos/{id}', [AlunoController::class, 'destroy']);
    });
});
