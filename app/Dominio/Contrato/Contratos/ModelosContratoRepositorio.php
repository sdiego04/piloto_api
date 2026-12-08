<?php

declare(strict_types=1);

namespace App\Dominio\Contrato\Contratos;

interface ModelosContratoRepositorio
{
    /** @return list<array{id: string, nome: string, conteudo: string, padrao: bool}> */
    public function listar(int $academiaId): array;

    /** @return array{id: string, nome: string, conteudo: string, padrao: bool}|null */
    public function buscar(int $academiaId, string $id): ?array;

    /** @return array{id: string, nome: string, conteudo: string, padrao: bool} */
    public function criar(int $academiaId, string $nome, string $conteudo): array;

    /** @return array{id: string, nome: string, conteudo: string, padrao: bool}|null */
    public function atualizar(int $academiaId, string $id, string $nome, string $conteudo): ?array;

    public function excluir(int $academiaId, string $id): bool;
}
