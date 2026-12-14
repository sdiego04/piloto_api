<?php

declare(strict_types=1);

namespace App\Dominio\Financeiro\Entidades;

enum StatusMensalidade: string
{
    case Pendente = 'pending';
    case Paga = 'paid';
    case Cancelada = 'cancelled';
}
