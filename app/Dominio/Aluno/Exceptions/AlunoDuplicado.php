<?php

declare(strict_types=1);

namespace App\Dominio\Aluno\Exceptions;

use DomainException;

final class AlunoDuplicado extends DomainException
{
    /** @param array<string, list<string>> $erros */
    public function __construct(public readonly array $erros)
    {
        parent::__construct('Já existe um aluno com estes dados na academia.');
    }
}
