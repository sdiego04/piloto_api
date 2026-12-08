<?php

declare(strict_types=1);

namespace App\Dominio\Aluno\Infraestrutura;

use App\Dominio\Aluno\Contratos\TransacaoAluno;
use Illuminate\Support\Facades\DB;

final class TransacaoAlunoDB implements TransacaoAluno
{
    public function executar(callable $operacao): mixed
    {
        return DB::transaction($operacao);
    }
}
