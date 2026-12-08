<?php

declare(strict_types=1);

namespace App\Dominio\Aluno\Servicos;

use App\Dominio\Aluno\Contratos\GraduacaoRepositorio;
use App\Dominio\Aluno\DTOS\GraduacaoInput;
use App\Dominio\Aluno\Entidades\Graduacao;
use App\Dominio\Aluno\Exceptions\GraduacaoInvalida;
use DateTimeImmutable;

final readonly class GraduacaoApplicationService
{
    public function __construct(private GraduacaoRepositorio $graduacoes) {}

    /** @return list<Graduacao>|null */
    public function listar(int $academiaId, string $alunoId): ?array
    {
        return $this->graduacoes->listar($academiaId, $alunoId);
    }

    public function registrar(int $academiaId, string $alunoId, GraduacaoInput $input): ?Graduacao
    {
        $data = DateTimeImmutable::createFromFormat('!Y-m-d', $input->data);
        if ($data === false || $data->format('Y-m-d') !== $input->data || $data > new DateTimeImmutable('today')) {
            throw new GraduacaoInvalida('Informe uma data válida que não seja futura.');
        }
        if ($input->grau !== null && ($input->grau < 0 || $input->grau > 2147483647)) {
            throw new GraduacaoInvalida('Informe um grau inteiro não negativo.');
        }

        return $this->graduacoes->registrar($academiaId, $alunoId, $input);
    }
}
