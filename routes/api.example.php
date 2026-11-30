<?php

/**
 * Exemplo de Rotas para Autenticação com Access Token e Refresh Token
 * 
 * Adicionar ao arquivo: routes/api.php
 */

use App\Http\Controllers\Api\AutenticacaoController;
use Illuminate\Support\Facades\Route;

// Rotas públicas (sem autenticação)
Route::prefix('v1')->group(function () {
    // Login e obter tokens
    Route::post('/login', [AutenticacaoController::class, 'login'])
        ->name('api.login');

    // Renovar access token usando refresh token
    Route::post('/refresh-token', [AutenticacaoController::class, 'renovarAccessToken'])
        ->name('api.refresh-token');
});

// Rotas protegidas (requer access token válido)
Route::prefix('v1')->middleware('auth:api')->group(function () {
    // Fazer logout
    Route::post('/logout', [AutenticacaoController::class, 'logout'])
        ->name('api.logout');

    // Obter perfil do usuário autenticado
    Route::get('/perfil', [AutenticacaoController::class, 'perfil'])
        ->name('api.perfil');
});

/**
 * NOTAS IMPORTANTES:
 * 
 * 1. Middleware 'auth:api' deve validar o access token:
 *    - Verificar se token está no header Authorization
 *    - Validar se token é válido (não expirado, não revogado)
 *    - Extrair usuario_id do token
 *    - Atualizar $request->user()
 * 
 * 2. O refresh_token NÃO deve ser enviado em rotas protegidas
 *    - Apenas usado em POST /refresh-token
 *    - Nunca deve ser exposto na resposta de rotas protegidas
 * 
 * 3. Em caso de access token expirado:
 *    - Retornar 401 Unauthorized
 *    - Cliente deve usar refresh_token para renovar
 * 
 * 4. Em caso de refresh token expirado:
 *    - Retornar 400 Bad Request
 *    - Cliente deve redirecionar para login
 */
