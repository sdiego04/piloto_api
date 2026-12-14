<?php

declare(strict_types=1);

namespace App\Providers;

use App\Dominio\Financeiro\Contratos\FinanceiroRepositorio;
use App\Dominio\Financeiro\Infraestrutura\FinanceiroRepository;
use Illuminate\Support\ServiceProvider;

final class FinanceiroServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(FinanceiroRepositorio::class, FinanceiroRepository::class);
    }
}
