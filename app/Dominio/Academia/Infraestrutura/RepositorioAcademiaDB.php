<?php

declare(strict_types=1);

namespace App\Dominio\Academia\Infraestrutura;

use App\Dominio\Academia\Contratos\RepositorioAcademia;
use Illuminate\Support\Facades\DB;

final class RepositorioAcademiaDB implements RepositorioAcademia
{
    public function criar(string $nome): int
    {
        return (int) DB::table('academias')->insertGetId([
            'nome' => $nome,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
