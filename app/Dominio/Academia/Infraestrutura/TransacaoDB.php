<?php

declare(strict_types=1);

namespace App\Dominio\Academia\Infraestrutura;

use App\Dominio\Academia\Contratos\Transacao;
use Illuminate\Support\Facades\DB;

final class TransacaoDB implements Transacao
{
    public function executar(callable $operacao): mixed
    {
        return DB::transaction($operacao);
    }
}
