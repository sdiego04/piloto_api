<?php

namespace App\Dominio\Autenticacao\Servicos;

use App\Dominio\Autenticacao\Contratos\RepositorioAutenticacao;

class ServicoDominioLoginAutenticacao
{
    public function __construct(
        private RepositorioAutenticacao $repositorio
    ) {}

    public function executar(int $usuarioId, string $senhaPlana): array
    {
        $autenticacao = $this->repositorio->obterPorUsuarioId($usuarioId);

        if (!$autenticacao) {
            throw new \DomainException("Autenticação não encontrada");
        }

        if (!$autenticacao->isAtivo()) {
            throw new \DomainException("Autenticação inativa");
        }

        if (!$autenticacao->verificarSenha($senhaPlana)) {
            throw new \DomainException("Senha incorreta");
        }

        $token = $autenticacao->gerarToken();
        $this->repositorio->atualizar($autenticacao);

        return [
            'token' => $token->getValor(),
            'dataExpiracao' => $token->getDataExpiracao(),
        ];
    }
}
