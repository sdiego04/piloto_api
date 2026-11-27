<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Dominio\Prajied\Contratos\RepositorioPrajied;
use App\Dominio\Prajied\Contratos\RepositorioExameGraduacao;
use App\Dominio\Prajied\Infraestrutura\RepositorioPrajiedDB;
use App\Dominio\Prajied\Infraestrutura\RepositorioExameGraduacaoDB;

class PrajiedServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            RepositorioPrajied::class,
            RepositorioPrajiedDB::class
        );

        $this->app->bind(
            RepositorioExameGraduacao::class,
            RepositorioExameGraduacaoDB::class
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
