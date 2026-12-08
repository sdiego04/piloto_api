<?php

declare(strict_types=1);

namespace App\Providers;

use App\Dominio\Contrato\Application\ContratosAluno;
use App\Dominio\Contrato\Contratos\ModelosContratoRepositorio;
use App\Dominio\Contrato\Infraestrutura\ContratosAlunoDB;
use App\Dominio\Contrato\Infraestrutura\ModelosContratoDB;
use Illuminate\Support\ServiceProvider;

final class ContratoServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ModelosContratoRepositorio::class, ModelosContratoDB::class);
        $this->app->bind(ContratosAluno::class, ContratosAlunoDB::class);
    }
}
