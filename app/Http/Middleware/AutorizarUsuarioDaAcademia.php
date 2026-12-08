<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Dominio\Usuario\Application\IdentidadeUsuario;
use App\Dominio\Usuario\Application\UsuarioAutenticado;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final readonly class AutorizarUsuarioDaAcademia
{
    public function __construct(private IdentidadeUsuario $usuarios) {}

    public function handle(Request $request, Closure $next): Response
    {
        $atual = $request->attributes->get('usuarioAutenticado');
        $id = $request->route('id');
        $alvo = is_string($id) && ctype_digit($id) ? $this->usuarios->buscarPorId((int) $id) : null;
        if (! $atual instanceof UsuarioAutenticado || $atual->academiaId === null
            || $alvo === null || $alvo->academiaId !== $atual->academiaId) {
            abort(404);
        }

        return $next($request);
    }
}
