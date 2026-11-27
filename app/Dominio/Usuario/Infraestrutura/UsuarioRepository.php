<?php

namespace App\Dominio\Usuario\Infraestrutura;

use App\Dominio\Usuario\Contratos\UsuarioRepositoryInterface;
use App\Dominio\Usuario\Entidades\Usuario;
use App\Models\UsuarioModel;

class UsuarioRepository implements UsuarioRepositoryInterface
{
    private UsuarioModel $usuarioModel;

    public function __construct()
    {
        $this->usuarioModel = new UsuarioModel();
    }

    public function salvar(Usuario $usuario): void
    {
        // Implementar lógica de salvar usuário
    }

    public function buscarPorId(int $id): ?Usuario
    {
       $usuario = $this->usuarioModel->find($id);
       if (!$usuario) {
           return null;
       }
       return UsuarioMapper::arrayToEntity($usuario->toArray());
    }

    public function buscarTodos(): array
    {
        // Implementar lógica de buscar todos os usuários
    }

    public function deletar(int $id): void
    {
        // Implementar lógica de deletar usuário
    }

    public function buscarPorEmail(string $email): ?Usuario
    {
        // Implementar lógica de buscar usuário por email
    }
}