<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Dominio\Usuario\Application\UsuarioAutenticado;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class ExigirAdministrador
{
    public function handle(Request $request, Closure $next): Response
    {
        $usuario = $request->attributes->get('usuarioAutenticado');
        abort_unless($usuario instanceof UsuarioAutenticado && $usuario->administrador, 403, 'Acesso restrito a administradores.');

        return $next($request);
    }
}
