<?php

declare(strict_types=1);

namespace App\Dominio\Usuario\Application;

final readonly class UsuarioAutenticado
{
    public function __construct(
        public int $id,
        public ?int $academiaId,
        public string $email,
        public string $nome,
        public bool $administrador = false,
    ) {}
}
