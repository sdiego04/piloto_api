<?php

declare(strict_types=1);

namespace App\Dominio\Financeiro\Entidades;

enum TipoLancamento: string
{
    case Receita = 'income';
    case Despesa = 'expense';
}
