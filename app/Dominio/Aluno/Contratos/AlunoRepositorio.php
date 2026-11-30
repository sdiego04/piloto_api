<?php

namespace App\Dominio\Aluno\Contratos;

use App\Dominio\Aluno\Entidades\Aluno;

interface AlunoRepositorio
{
    public function salvar(Aluno $aluno): void;

    public function buscarPorId(int $id): ?Aluno;

    public function buscarPorUid(string $uid): ?Aluno;

    public function buscarPorCpf(string $cpf): ?Aluno;

    public function buscarPorEmail(string $email): ?Aluno;

    public function buscarTodos(int $page = 1, int $pageSize = 10, ?string $filtro = null): array;

    public function atualizar(Aluno $aluno): void;

    public function deletar(int $id): void;

    public function contar(?string $filtro = null): int;
}
