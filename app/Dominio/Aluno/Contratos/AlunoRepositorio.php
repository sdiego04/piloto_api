<?php

declare(strict_types=1);

namespace App\Dominio\Aluno\Contratos;

use App\Dominio\Aluno\Entidades\Aluno;

interface AlunoRepositorio
{
    public function buscar(int $academiaId, string $id): ?Aluno;

    /** @return array<string, list<string>> */
    public function duplicidades(int $academiaId, string $cpf, string $email, ?string $ignorarId): array;

    /** @return array{items: list<Aluno>, total: int} */
    public function listar(int $academiaId, int $pagina, int $porPagina): array;

    public function salvar(Aluno $aluno): Aluno;

    public function excluir(int $academiaId, string $id): bool;
}
