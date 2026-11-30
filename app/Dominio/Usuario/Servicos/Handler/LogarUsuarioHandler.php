<?php

namespace App\Dominio\Usuario\Servicos\Handler;

use App\Dominio\ObjetoDeValor\Status;
use App\Dominio\Usuario\Contratos\UsuarioRepositoryInterface;
use Illuminate\Support\Facades\Hash;

class LogarUsuarioHandler implements \App\Dominio\Autenticacao\Contratos\LogarServiceInterface
{
    private UsuarioRepositoryInterface $usuarioRepository;

    public function __construct(UsuarioRepositoryInterface $usuarioRepository)
    {
        $this->usuarioRepository = $usuarioRepository;
    }

    public function logar(string $username, string $senha)
    {
        $username = new \App\Dominio\ObjetoDeValor\Email($username);
        $usuario = $this->usuarioRepository->buscarPorEmail($username->__toString());
        if (!$usuario) {
            throw new \DomainException("Usuário não encontrado.");
        }elseif ($usuario->getStatus() != Status::ATIVO) {
            throw new \DomainException("Usuário inativo.");
        }

        if (!$usuario || !Hash::check($senha, $usuario->getSenha())) {
            throw new \DomainException("Senha incorreta.");
        }

        $data = [
            'uid' => $usuario->getUid(),
            'nome' => $usuario->getNome(),
            'email' => $usuario->getEmail(),
            'tipoPessoa' => $usuario->getTipoPessoa(),
            'status' => $usuario->getStatus(),
        ];
        return $data;
    }
}