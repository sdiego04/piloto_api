<?php

namespace App\Dominio\Autenticacao\Servicos;

use App\Dominio\Autenticacao\Contratos\RepositorioAutenticacao;

class ServicoDominioRenovarAccessToken
{
    public function __construct(
        private RepositorioAutenticacao $repositorio
    ) {}

    public function executar(string $refreshToken): array
    {
        $autenticacao = $this->repositorio->obterPorRefreshToken($refreshToken);

        if (!$autenticacao) {
            throw new \DomainException("Refresh token não encontrado");
        }

        if (!$autenticacao->isAtivo()) {
            throw new \DomainException("Autenticação inativa");
        }

        $refreshTokenObj = $autenticacao->getRefreshToken();
        
        if (!$refreshTokenObj || !$refreshTokenObj->estaValido()) {
            throw new \DomainException("Refresh token inválido ou expirado");
        }

        $accessToken = $autenticacao->renovarAccessToken();
        $this->repositorio->atualizar($autenticacao);

        return [
            'access_token' => $accessToken->getValor(),
            'access_token_expires_in' => 900, // 15 minutos em segundos
            'refresh_token' => $refreshTokenObj->getValor(),
            'refresh_token_expires_in' => 604800, // 7 dias em segundos
            'token_type' => 'Bearer',
        ];
    }
}
