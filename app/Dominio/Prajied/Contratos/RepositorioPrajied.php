<?php

namespace App\Dominio\Prajied\Contratos;

use App\Dominio\Prajied\Entidades\Prajied;

interface RepositorioPrajied
{
    public function salvar(Prajied $prajied): void;

    public function atualizar(Prajied $prajied): void;

    public function obterPorId(int $id): ?Prajied;

    public function obterTodos(): array;

    public function obterPorPosicao(int $posicao): ?Prajied;

    public function obterProxima(int $posicaoAtual): ?Prajied;

    public function deletar(int $id): void;

    public function listar(int $pagina = 1, int $limite = 10): array;

    public function contar(): int;

    public function existeNome(string $nome, ?int $excluindoId = null): bool;
}
