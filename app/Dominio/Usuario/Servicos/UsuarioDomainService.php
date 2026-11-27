<?php

namespace App\Dominio\Usuario\Servicos;

use App\Dominio\ObjetoDeValor\TipoPessoa;
use App\Dominio\Usuario\Contratos\UsuarioRepositoryInterface;
use App\Dominio\Usuario\Entidades\Usuario;


use DomainException;

class UsuarioDomainService
{
    public function __construct(
        private UsuarioRepositoryInterface  $usuarioRepository
    ) {}

    public function buscarUsuarioPorId(string $id): ?Usuario
    {
        return $this->usuarioRepository->buscarPorId($id);
    }

    public function registrarUsuario(Usuario $usuario): void
    {
        if ($this->usuarioRepository->existeEmail($usuario->getEmail())) {
            throw new DomainException("Este e-mail já está em uso.");
        }

        // Descobre qual documento validar com base no tipo do usuário
        $documento = $usuario->getTipo() === TipoPessoa::FISICA
            ? $usuario->getDadosPF()->cpf
            : $usuario->getDadosPJ()->cnpj;

        if ($this->usuarioRepository->existeDocumento($documento)) {
            throw new DomainException("Este documento já está registrado.");
        }

        $this->usuarioRepository->adicionar($usuario);
    }
}
