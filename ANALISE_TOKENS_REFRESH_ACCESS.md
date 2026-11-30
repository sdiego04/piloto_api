# Análise: Implementação de Refresh Token e Access Token

## 📋 Situação Atual

### Estrutura Existente
O domínio de autenticação (`Autenticacao`) possui:
- **Entidade**: `Autenticacao` - gerencia senha e um único token
- **ValueObject**: `Token` - representa token com validade de 24h
- **Serviço de Login**: `ServicoDominioLoginAutenticacao` - gera apenas 1 token ao logar

### Problema
O sistema atual **gera apenas UM token** ao logar, sem distinção entre:
- **Access Token**: Token de curta duração (15-30 min) para acessar recursos
- **Refresh Token**: Token de longa duração (7-30 dias) para renovar o access token

## 🎯 Solução Proposta

### 1. Criar ValueObject `RefreshToken`
Novo arquivo: `app/Dominio/Autenticacao/ValueObjects/RefreshToken.php`
- Válido por 7 dias (configurável)
- Pode ser revogado no BD

### 2. Extender a Entidade `Autenticacao`
Modificar: `app/Dominio/Autenticacao/Entidades/Autenticacao.php`
- Adicionar propriedade `$refreshToken` (nullable)
- Adicionar método `gerarRefreshToken()` 
- Adicionar método `renovarAccessToken()` usando refresh token

### 3. Atualizar o ValueObject `Token`
Modificar: `app/Dominio/Autenticacao/ValueObjects/Token.php`
- Reduzir expiração para 15 minutos (access token)

### 4. Atualizar o Serviço de Login
Modificar: `app/Dominio/Autenticacao/Servicos/ServicoDominioLoginAutenticacao.php`
- Retornar ambos os tokens (access + refresh)

### 5. Criar Serviço de Renovação
Novo arquivo: `app/Dominio/Autenticacao/Servicos/ServicoDominioRenovarAccessToken.php`
- Validar refresh token
- Gerar novo access token
- Manter refresh token válido

### 6. Atualizar Repositório
Modificar: `app/Dominio/Autenticacao/Infraestrutura/RepositorioAutenticacaoDB.php`
- Adicionar métodos para trabalhar com refresh token
- Adicionar método `obterPorRefreshToken()`
- Adicionar método `revogarRefreshToken()`

### 7. Atualizar DTO
Modificar: `app/Dominio/Autenticacao/DTOS/AutenticacaoDTO.php`
- Adicionar campos para refresh token

### 8. Criar/Atualizar Migration
- Adicionar colunas: `refresh_token`, `data_expiracao_refresh_token`, `refresh_token_revogado`

## 📊 Fluxo de Login

```
1. Usuário faz login (email + senha)
   ↓
2. ServicoDominioLoginAutenticacao valida credenciais
   ↓
3. Gera Access Token (15 min)
4. Gera Refresh Token (7 dias)
   ↓
5. Retorna ambos os tokens ao cliente
   
Login Response:
{
  "access_token": "...",
  "access_token_expires_in": 900,
  "refresh_token": "...",
  "refresh_token_expires_in": 604800,
  "token_type": "Bearer"
}
```

## 🔄 Fluxo de Renovação

```
1. Access token expirou
2. Cliente envia refresh token
   ↓
3. ServicoDominioRenovarAccessToken valida refresh token
4. Gera novo Access Token (15 min)
5. Refresh Token permanece válido
   ↓
6. Retorna novo access token
```

## 💾 Alterações no Banco de Dados

```php
// Adicionar à tabela autenticacoes:
$table->string('refresh_token')->nullable();
$table->dateTime('data_expiracao_refresh_token')->nullable();
$table->boolean('refresh_token_revogado')->default(false);
```

## 🔐 Segurança

- Access tokens curtos reduzem tempo de exposição
- Refresh tokens longos permitem sessão prolongada
- Refresh tokens podem ser revogados imediatamente em caso de logout
- Ambos são hash gerados com `random_bytes(32)` e `bin2hex()`

## ✅ Próximos Passos

1. Criar `RefreshToken.php` (ValueObject)
2. Atualizar `Autenticacao.php` (Entidade)
3. Atualizar `Token.php` (reduzir para 15 min)
4. Atualizar `ServicoDominioLoginAutenticacao.php` (retornar ambos)
5. Criar `ServicoDominioRenovarAccessToken.php` (novo serviço)
6. Atualizar `RepositorioAutenticacaoDB.php` (métodos refresh)
7. Criar Migration para adicionar colunas
8. Atualizar testes/controllers para consumir novos tokens
