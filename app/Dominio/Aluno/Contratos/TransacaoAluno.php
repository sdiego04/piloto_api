<?php

declare(strict_types=1);

namespace App\Dominio\Aluno\Contratos;

interface TransacaoAluno
{
    public function executar(callable $operacao): mixed;
}
