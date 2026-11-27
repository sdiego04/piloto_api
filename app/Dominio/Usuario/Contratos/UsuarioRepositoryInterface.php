<?php

namespace App\Dominio\Usuario\Contratos;

use App\Dominio\Usuario\Entidades\Usuario;

interface UsuarioRepositoryInterface
{
    public function salvar(Usuario $usuario): void;
    public function buscarPorEmail(string $email): ?Usuario;
    public function buscarPorId(int $id): ?Usuario;
    public function buscarTodos(): array;
    public function deletar(int $id): void;
}