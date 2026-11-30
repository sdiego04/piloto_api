# Guia de Uso: Access Token e Refresh Token

## 📌 Visão Geral

A partir de agora, o sistema de autenticação gera **dois tokens**:

1. **Access Token** - Válido por **15 minutos** (usado para acessar recursos protegidos)
2. **Refresh Token** - Válido por **7 dias** (usado para gerar um novo access token quando o anterior expira)

---

## 🔐 Fluxo de Login

### Request
```bash
POST /api/login
Content-Type: application/json

{
  "usuario_id": 1,
  "senha": "senha_do_usuario"
}
```

### Response (200 OK)
```json
{
  "access_token": "a1b2c3d4e5f6...",
  "access_token_expires_in": 900,
  "refresh_token": "x9y8z7w6v5u4...",
  "refresh_token_expires_in": 604800,
  "token_type": "Bearer"
}
```

### Descrição dos campos:
- `access_token`: Token para usar em requisições autenticadas (15 min)
- `access_token_expires_in`: Tempo em segundos até expiração do access token
- `refresh_token`: Token para renovar o access token (7 dias)
- `refresh_token_expires_in`: Tempo em segundos até expiração do refresh token
- `token_type`: Tipo de token ("Bearer")

---

## 🔄 Renovar Access Token

Quando o access token expira (após 15 minutos), o cliente deve usar o refresh token para gerar um novo access token **sem pedir ao usuário para fazer login novamente**.

### Request
```bash
POST /api/refresh-token
Content-Type: application/json

{
  "refresh_token": "x9y8z7w6v5u4..."
}
```

### Response (200 OK)
```json
{
  "access_token": "novo_a1b2c3d4e5f6...",
  "access_token_expires_in": 900,
  "refresh_token": "x9y8z7w6v5u4...",
  "refresh_token_expires_in": 604800,
  "token_type": "Bearer"
}
```

**Nota**: O refresh token continua o mesmo. Apenas o access token é renovado.

---

## 🚪 Logout

Ao fazer logout, o refresh token deve ser revogado. Isso impede que o usuário continue usando o refresh token para gerar novos access tokens.

### Request
```bash
POST /api/logout
Authorization: Bearer <access_token>
Content-Type: application/json

{
  "usuario_id": 1
}
```

### Response (200 OK)
```json
{
  "message": "Logout realizado com sucesso"
}
```

**Importante**: Após logout, o `refresh_token` é revogado e não poderá ser usado mais.

---

## 🛡️ Como Usar em Requisições Autenticadas

### Request com Access Token
```bash
GET /api/recurso-protegido
Authorization: Bearer a1b2c3d4e5f6...
```

---

## ⚠️ Tratamento de Erros

### Access Token Expirado
Se receber erro 401 ao fazer requisição:

```json
{
  "error": "Unauthorized",
  "message": "Access token expirado"
}
```

**Ação**: Use o refresh token para gerar um novo access token.

### Refresh Token Expirado
Se tentar renovar com refresh token expirado:

```json
{
  "error": "Bad Request",
  "message": "Refresh token inválido ou expirado"
}
```

**Ação**: Redirecione o usuário para fazer login novamente.

### Refresh Token Revogado (após logout)
Se tentar usar refresh token que foi revogado:

```json
{
  "error": "Bad Request",
  "message": "Refresh token inválido ou expirado"
}
```

**Ação**: Redirecione o usuário para fazer login novamente.

---

## 📋 Resumo de Endpoints (a implementar no Controller)

| Método | Endpoint | Descrição |
|--------|----------|-----------|
| POST | `/api/login` | Fazer login e obter tokens |
| POST | `/api/refresh-token` | Renovar access token |
| POST | `/api/logout` | Revogar refresh token e fazer logout |
| GET | `/api/recurso-protegido` | Acessar recurso (requer access token válido) |

---

## 🔧 Implementação no Controller

### Exemplo usando os Serviços de Domínio

```php
namespace App\Http\Controllers;

use App\Dominio\Autenticacao\Servicos\ServicoDominioLoginAutenticacao;
use App\Dominio\Autenticacao\Servicos\ServicoDominioRenovarAccessToken;
use App\Dominio\Autenticacao\Servicos\ServicoDominioLogoutAutenticacao;
use Illuminate\Http\Request;

class AutenticacaoController extends Controller
{
    public function __construct(
        private ServicoDominioLoginAutenticacao $servicoLogin,
        private ServicoDominioRenovarAccessToken $servicoRenovar,
        private ServicoDominioLogoutAutenticacao $servicoLogout,
    ) {}

    public function login(Request $request)
    {
        try {
            $tokens = $this->servicoLogin->executar(
                $request->input('usuario_id'),
                $request->input('senha')
            );
            
            return response()->json($tokens);
        } catch (\DomainException $e) {
            return response()->json(['error' => $e->getMessage()], 401);
        }
    }

    public function renovar(Request $request)
    {
        try {
            $tokens = $this->servicoRenovar->executar(
                $request->input('refresh_token')
            );
            
            return response()->json($tokens);
        } catch (\DomainException $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    public function logout(Request $request)
    {
        try {
            $this->servicoLogout->executar(
                $request->input('usuario_id')
            );
            
            return response()->json(['message' => 'Logout realizado com sucesso']);
        } catch (\DomainException $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }
}
```

---

## 🎯 Fluxo Completo no Frontend

### 1. Login
```javascript
// Usuario faz login
const loginResponse = await fetch('/api/login', {
  method: 'POST',
  body: JSON.stringify({ usuario_id: 1, senha: 'senha' })
});

const { access_token, refresh_token } = await loginResponse.json();

// Armazenar tokens (localStorage ou sessionStorage)
localStorage.setItem('access_token', access_token);
localStorage.setItem('refresh_token', refresh_token);
```

### 2. Requisição Autenticada
```javascript
// Fazer requisição com access token
const response = await fetch('/api/recurso-protegido', {
  headers: {
    'Authorization': `Bearer ${localStorage.getItem('access_token')}`
  }
});

if (response.status === 401) {
  // Access token expirou, renovar
  await renovarAccessToken();
  // Repetir requisição
}
```

### 3. Renovar Access Token
```javascript
async function renovarAccessToken() {
  const response = await fetch('/api/refresh-token', {
    method: 'POST',
    body: JSON.stringify({
      refresh_token: localStorage.getItem('refresh_token')
    })
  });

  if (response.ok) {
    const { access_token } = await response.json();
    localStorage.setItem('access_token', access_token);
  } else {
    // Refresh token expirou ou foi revogado
    // Redirecionar para login
    window.location.href = '/login';
  }
}
```

### 4. Logout
```javascript
// Fazer logout
await fetch('/api/logout', {
  method: 'POST',
  body: JSON.stringify({ usuario_id: 1 })
});

// Limpar tokens locais
localStorage.removeItem('access_token');
localStorage.removeItem('refresh_token');

// Redirecionar para página de login
window.location.href = '/login';
```

---

## ✅ Checklist de Implementação

- [x] ValueObject `RefreshToken` criado
- [x] Entidade `Autenticacao` atualizada com refresh token
- [x] Token.php reduzido para 15 minutos
- [x] Serviço `ServicoDominioLoginAutenticacao` retorna ambos tokens
- [x] Serviço `ServicoDominioRenovarAccessToken` criado
- [x] Serviço `ServicoDominioLogoutAutenticacao` criado
- [x] Repositório atualizado com novos métodos
- [x] Migration criada e executada
- [ ] Controller implementado com endpoints
- [ ] Testes unitários para os serviços
- [ ] Middleware para validar access token
- [ ] Documentação API (Swagger/OpenAPI)

---

## 🔗 Referências

- [RFC 6749 - OAuth 2.0](https://tools.ietf.org/html/rfc6749) - Padrão para autorização com refresh tokens
- [JWT Best Practices](https://tools.ietf.org/html/rfc8949) - Boas práticas para tokens
