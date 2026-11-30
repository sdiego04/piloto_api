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

        $accessToken = $autenticacao->gerarToken();
        $refreshToken = $autenticacao->gerarRefreshToken();
        $this->repositorio->atualizar($autenticacao);

        return [
            'access_token' => $accessToken->getValor(),
            'access_token_expires_in' => 900, // 15 minutos em segundos
            'refresh_token' => $refreshToken->getValor(),
            'refresh_token_expires_in' => 604800, // 7 dias em segundos
            'token_type' => 'Bearer',
        ];
    }
}
