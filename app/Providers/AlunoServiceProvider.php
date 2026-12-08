<?php

declare(strict_types=1);

namespace App\Providers;

use App\Dominio\Aluno\Contratos\AlunoRepositorio;
use App\Dominio\Aluno\Infraestrutura\AlunoRepository;
use Illuminate\Support\ServiceProvider;

final class AlunoServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(AlunoRepositorio::class, AlunoRepository::class);
    }
}
