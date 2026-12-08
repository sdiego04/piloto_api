<?php

declare(strict_types=1);

namespace App\Dominio\Aluno\Contratos;

use App\Dominio\Aluno\DTOS\GraduacaoInput;
use App\Dominio\Aluno\Entidades\Graduacao;

interface GraduacaoRepositorio
{
    /** @return list<Graduacao>|null */
    public function listar(int $academiaId, string $alunoId): ?array;

    public function registrar(int $academiaId, string $alunoId, GraduacaoInput $input): ?Graduacao;
}
