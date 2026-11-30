<?php

namespace Tests\Unit\Dominio\Autenticacao;

use App\Dominio\Autenticacao\Entidades\Autenticacao;
use App\Dominio\Autenticacao\ValueObjects\Token;
use App\Dominio\Autenticacao\ValueObjects\RefreshToken;
use PHPUnit\Framework\TestCase;

class AutenticacaoEntityTest extends TestCase
{
    public function test_criar_autenticacao()
    {
        $autenticacao = Autenticacao::criar(1, 'senha_teste_123');
        
        $this->assertEquals(1, $autenticacao->getUsuarioId());
        $this->assertTrue($autenticacao->isAtivo());
        $this->assertNull($autenticacao->getToken());
        $this->assertNull($autenticacao->getRefreshToken());
    }

    public function test_gerar_token()
    {
        $autenticacao = Autenticacao::criar(1, 'senha_teste_123');
        $token = $autenticacao->gerarToken();
        
        $this->assertInstanceOf(Token::class, $token);
        $this->assertNotEmpty($token->getValor());
        $this->assertFalse($token->estaExpirado());
    }

    public function test_gerar_refresh_token()
    {
        $autenticacao = Autenticacao::criar(1, 'senha_teste_123');
        $refreshToken = $autenticacao->gerarRefreshToken();
        
        $this->assertInstanceOf(RefreshToken::class, $refreshToken);
        $this->assertNotEmpty($refreshToken->getValor());
        $this->assertTrue($refreshToken->estaValido());
        $this->assertFalse($refreshToken->isRevogado());
    }

    public function test_gerar_ambos_tokens()
    {
        $autenticacao = Autenticacao::criar(1, 'senha_teste_123');
        
        $accessToken = $autenticacao->gerarToken();
        $refreshToken = $autenticacao->gerarRefreshToken();
        
        $this->assertNotNull($autenticacao->getToken());
        $this->assertNotNull($autenticacao->getRefreshToken());
        $this->assertNotEquals($accessToken->getValor(), $refreshToken->getValor());
    }

    public function test_revogar_refresh_token()
    {
        $autenticacao = Autenticacao::criar(1, 'senha_teste_123');
        $autenticacao->gerarRefreshToken();
        
        $this->assertTrue($autenticacao->getRefreshToken()->estaValido());
        
        $autenticacao->revogarRefreshToken();
        
        $this->assertTrue($autenticacao->getRefreshToken()->isRevogado());
    }

    public function test_renovar_access_token_com_refresh_valido()
    {
        $autenticacao = Autenticacao::criar(1, 'senha_teste_123');
        $autenticacao->gerarRefreshToken();
        
        $novoAccessToken = $autenticacao->renovarAccessToken();
        
        $this->assertInstanceOf(Token::class, $novoAccessToken);
        $this->assertNotEmpty($novoAccessToken->getValor());
    }

    public function test_renovar_access_token_sem_refresh_token()
    {
        $autenticacao = Autenticacao::criar(1, 'senha_teste_123');
        
        $this->expectException(\DomainException::class);
        $this->expectExceptionMessage("Refresh token inválido ou expirado");
        
        $autenticacao->renovarAccessToken();
    }

    public function test_renovar_access_token_com_refresh_revogado()
    {
        $autenticacao = Autenticacao::criar(1, 'senha_teste_123');
        $autenticacao->gerarRefreshToken();
        $autenticacao->revogarRefreshToken();
        
        $this->expectException(\DomainException::class);
        $this->expectExceptionMessage("Refresh token inválido ou expirado");
        
        $autenticacao->renovarAccessToken();
    }

    public function test_verificar_senha_correta()
    {
        $autenticacao = Autenticacao::criar(1, 'senha_teste_123');
        
        $this->assertTrue($autenticacao->verificarSenha('senha_teste_123'));
    }

    public function test_verificar_senha_incorreta()
    {
        $autenticacao = Autenticacao::criar(1, 'senha_teste_123');
        
        $this->assertFalse($autenticacao->verificarSenha('senha_errada'));
    }

    public function test_alterar_senha()
    {
        $autenticacao = Autenticacao::criar(1, 'senha_antiga');
        
        $autenticacao->alterarSenha('senha_nova');
        
        $this->assertTrue($autenticacao->verificarSenha('senha_nova'));
        $this->assertFalse($autenticacao->verificarSenha('senha_antiga'));
        $this->assertNull($autenticacao->getToken());
        $this->assertNull($autenticacao->getRefreshToken());
    }

    public function test_desativar_autenticacao()
    {
        $autenticacao = Autenticacao::criar(1, 'senha_teste_123');
        $autenticacao->gerarToken();
        $autenticacao->gerarRefreshToken();
        
        $autenticacao->desativar();
        
        $this->assertFalse($autenticacao->isAtivo());
        $this->assertNull($autenticacao->getToken());
        $this->assertNull($autenticacao->getRefreshToken());
    }

    public function test_ativar_autenticacao()
    {
        $autenticacao = Autenticacao::criar(1, 'senha_teste_123');
        $autenticacao->desativar();
        
        $autenticacao->ativar();
        
        $this->assertTrue($autenticacao->isAtivo());
    }
}
