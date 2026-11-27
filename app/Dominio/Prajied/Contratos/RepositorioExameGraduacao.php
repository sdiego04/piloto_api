<?php

namespace App\Dominio\Prajied\Contratos;

use App\Dominio\Prajied\Entidades\ExameGraduacao;

interface RepositorioExameGraduacao
{
    public function salvar(ExameGraduacao $exame): void;

    public function atualizar(ExameGraduacao $exame): void;

    public function obterPorId(int $id): ?ExameGraduacao;

    public function obterPorAluno(int $alunoId): array;

    public function obterProximos(): array;

    public function deletar(int $id): void;

    public function listar(int $pagina = 1, int $limite = 10): array;

    public function contar(): int;

    public function contarPorStatus(string $status): int;
}
