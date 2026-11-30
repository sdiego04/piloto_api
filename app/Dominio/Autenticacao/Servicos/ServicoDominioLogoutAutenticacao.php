<?php

namespace App\Dominio\Autenticacao\Servicos;

use App\Dominio\Autenticacao\Contratos\RepositorioAutenticacao;

class ServicoDominioLogoutAutenticacao
{
    public function __construct(
        private RepositorioAutenticacao $repositorio
    ) {}

    public function executar(int $usuarioId): void
    {
        $autenticacao = $this->repositorio->obterPorUsuarioId($usuarioId);

        if (!$autenticacao) {
            throw new \DomainException("Autenticação não encontrada");
        }

        $autenticacao->revogarRefreshToken();
        $this->repositorio->atualizar($autenticacao);
    }
}
