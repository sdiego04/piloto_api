<?php

declare(strict_types=1);

namespace App\Dominio\Academia\Contratos;

interface Transacao
{
    public function executar(callable $operacao): mixed;
}
