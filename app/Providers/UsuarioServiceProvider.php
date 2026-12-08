<?php

declare(strict_types=1);

namespace App\Providers;

use App\Dominio\Usuario\Application\IdentidadeUsuario;
use App\Dominio\Usuario\Infraestrutura\IdentidadeUsuarioDB;
use Illuminate\Support\ServiceProvider;

final class UsuarioServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(IdentidadeUsuario::class, IdentidadeUsuarioDB::class);
    }
}
