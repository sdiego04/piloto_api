<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::group(['prefix' => 'v1'], function () {
    Route::post('usuarios', [\App\Http\Controllers\api\v1\UsuarioController::class, 'store']);
    Route::get('usuarios/{id}', [\App\Http\Controllers\api\v1\UsuarioController::class, 'index']);
});
