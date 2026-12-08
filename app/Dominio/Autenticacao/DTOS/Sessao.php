<?php

declare(strict_types=1);

namespace App\Dominio\Autenticacao\DTOS;

use App\Dominio\Usuario\Application\UsuarioAutenticado;

final readonly class Sessao
{
    public function __construct(
        public string $accessToken,
        public string $refreshToken,
        public UsuarioAutenticado $usuario,
    ) {}
}
