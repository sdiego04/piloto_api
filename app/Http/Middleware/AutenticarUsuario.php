<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Dominio\Autenticacao\Servicos\AutenticacaoService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final readonly class AutenticarUsuario
{
    public function __construct(private AutenticacaoService $autenticacao) {}

    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();
        $usuario = $token === null ? null : $this->autenticacao->identificar($token);
        if ($usuario === null) {
            return response()->json(['message' => 'Não autenticado.'], 401);
        }

        $request->attributes->set('usuarioAutenticado', $usuario);

        return $next($request);
    }
}
