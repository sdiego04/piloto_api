<?php

declare(strict_types=1);

namespace App\Dominio\Aluno\Exceptions;

use DomainException;

final class FaixaAlteradaForaDaGraduacao extends DomainException
{
    public function __construct()
    {
        parent::__construct('Para alterar a faixa, registre uma graduação na linha do tempo.');
    }
}
