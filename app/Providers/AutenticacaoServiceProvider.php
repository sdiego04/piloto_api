<?php

declare(strict_types=1);

namespace App\Providers;

use App\Dominio\Autenticacao\Contratos\RepositorioAutenticacao;
use App\Dominio\Autenticacao\Infraestrutura\RepositorioAutenticacaoDB;
use Illuminate\Support\ServiceProvider;

final class AutenticacaoServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(RepositorioAutenticacao::class, RepositorioAutenticacaoDB::class);
    }
}
