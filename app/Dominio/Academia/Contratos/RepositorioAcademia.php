<?php

declare(strict_types=1);

namespace App\Dominio\Academia\Contratos;

interface RepositorioAcademia
{
    public function criar(string $nome): int;
}
