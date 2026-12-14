<?php

declare(strict_types=1);

namespace App\Providers;

use App\Dominio\Turma\Contratos\TurmaRepositorio;
use App\Dominio\Turma\Infraestrutura\TurmaRepository;
use Illuminate\Support\ServiceProvider;

final class TurmaServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(TurmaRepositorio::class, TurmaRepository::class);
    }
}
