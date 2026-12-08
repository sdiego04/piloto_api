<?php

declare(strict_types=1);

namespace App\Providers;

use App\Dominio\Academia\Contratos\RepositorioAcademia;
use App\Dominio\Academia\Contratos\Transacao;
use App\Dominio\Academia\Infraestrutura\RepositorioAcademiaDB;
use App\Dominio\Academia\Infraestrutura\TransacaoDB;
use Illuminate\Support\ServiceProvider;

final class AcademiaServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(RepositorioAcademia::class, RepositorioAcademiaDB::class);
        $this->app->bind(Transacao::class, TransacaoDB::class);
    }
}
