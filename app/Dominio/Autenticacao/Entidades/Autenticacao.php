<?php

namespace App\Dominio\Autenticacao\Entidades;

use App\Dominio\Autenticacao\ValueObjects\Senha;
use App\Dominio\Autenticacao\ValueObjects\Token;
use App\Dominio\Autenticacao\ValueObjects\RefreshToken;
use DateTime;

class Autenticacao
{
    private int $id;
    private int $usuarioId;
    private Senha $senha;
    private ?Token $token;
    private ?RefreshToken $refreshToken;
    private DateTime $dataCriacao;
    private DateTime $dataAtualizacao;
    private bool $ativo;

    private function __construct(
        int $usuarioId,
        Senha $senha
    ) {
        $this->usuarioId = $usuarioId;
        $this->senha = $senha;
        $this->token = null;
        $this->refreshToken = null;
        $this->dataCriacao = new DateTime();
        $this->dataAtualizacao = new DateTime();
        $this->ativo = true;
    }

    public static function criar(int $usuarioId, string $senhaPlana): self
    {
        $autenticacao = new self($usuarioId, Senha::criar($senhaPlana));
        return $autenticacao;
    }

    public static function deBd(
        int $id,
        int $usuarioId,
        string $senhaHash,
        ?string $token,
        ?string $dataExpiracao,
        ?string $refreshToken,
        ?string $dataExpiracaoRefreshToken,
        bool $refreshTokenRevogado,
        DateTime $dataCriacao,
        DateTime $dataAtualizacao,
        bool $ativo
    ): self {
        $autenticacao = new self($usuarioId, Senha::deBd($senhaHash));
        $autenticacao->id = $id;
        $autenticacao->dataCriacao = $dataCriacao;
        $autenticacao->dataAtualizacao = $dataAtualizacao;
        $autenticacao->ativo = $ativo;

        if ($token && $dataExpiracao) {
            $autenticacao->token = Token::deBd($token, $dataExpiracao);
        }

        if ($refreshToken && $dataExpiracaoRefreshToken) {
            $autenticacao->refreshToken = RefreshToken::deBd($refreshToken, $dataExpiracaoRefreshToken, $refreshTokenRevogado);
        }

        return $autenticacao;
    }

    public function gerarToken(): Token
    {
        $this->token = Token::gerar();
        $this->dataAtualizacao = new DateTime();
        return $this->token;
    }

    public function gerarRefreshToken(): RefreshToken
    {
        $this->refreshToken = RefreshToken::gerar();
        $this->dataAtualizacao = new DateTime();
        return $this->refreshToken;
    }

    public function verificarSenha(string $senhaPlana): bool
    {
        return $this->senha->verificar($senhaPlana);
    }

    public function renovarAccessToken(): Token
    {
        if (!$this->refreshToken || !$this->refreshToken->estaValido()) {
            throw new \DomainException("Refresh token inválido ou expirado");
        }

        return $this->gerarToken();
    }

    public function revogarRefreshToken(): void
    {
        if ($this->refreshToken) {
            $this->refreshToken->revogar();
            $this->dataAtualizacao = new DateTime();
        }
    }

    public function alterarSenha(string $novaSenha): void
    {
        if (!$this->ativo) {
            throw new \DomainException("Não é possível alterar senha de autenticação inativa");
        }

        $this->senha = Senha::criar($novaSenha);
        $this->token = null;
        $this->refreshToken = null;
        $this->dataAtualizacao = new DateTime();
    }

    public function desativar(): void
    {
        $this->ativo = false;
        $this->token = null;
        $this->refreshToken = null;
        $this->dataAtualizacao = new DateTime();
    }

    public function ativar(): void
    {
        $this->ativo = true;
        $this->dataAtualizacao = new DateTime();
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getUsuarioId(): int
    {
        return $this->usuarioId;
    }

    public function getSenha(): Senha
    {
        return $this->senha;
    }

    public function getToken(): ?Token
    {
        return $this->token;
    }

    public function getRefreshToken(): ?RefreshToken
    {
        return $this->refreshToken;
    }

    public function getDataCriacao(): DateTime
    {
        return $this->dataCriacao;
    }

    public function getDataAtualizacao(): DateTime
    {
        return $this->dataAtualizacao;
    }

    public function isAtivo(): bool
    {
        return $this->ativo;
    }
}
