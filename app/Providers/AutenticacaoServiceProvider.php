<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Dominio\Autenticacao\Contratos\RepositorioAutenticacao;
use App\Dominio\Autenticacao\Infraestrutura\RepositorioAutenticacaoDB;

class AutenticacaoServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            RepositorioAutenticacao::class,
            RepositorioAutenticacaoDB::class
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
