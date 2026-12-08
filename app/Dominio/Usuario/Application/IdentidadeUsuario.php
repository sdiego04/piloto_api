<?php

declare(strict_types=1);

namespace App\Dominio\Usuario\Application;

interface IdentidadeUsuario
{
    public function buscarPorEmail(string $email): ?UsuarioAutenticado;

    public function buscarPorId(int $id): ?UsuarioAutenticado;

    public function criar(int $academiaId, string $nome, string $email, string $tipoPessoa, string $documento, bool $administrador = false): UsuarioAutenticado;
}
