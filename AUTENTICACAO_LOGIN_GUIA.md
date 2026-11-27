# Guia de Autenticação - Controlador Login

## Visão Geral

O controlador `Login` fornece um sistema completo de autenticação com suporte a:
- ✅ Login com email e senha
- ✅ Logout com revogação de token
- ✅ Recuperação de senha
- ✅ Redefinição de senha
- ✅ Alteração de senha (usuário autenticado)
- ✅ Renovação de token
- ✅ Revogação de todos os tokens (logout de todos os dispositivos)

## Endpoints Disponíveis

### 1. Login
**POST** `/api/v1/login`

Realiza login e retorna um token de autenticação válido por 24 horas.

#### Request
```json
{
  "email": "usuario@exemplo.com",
  "password": "sua_senha"
}
```

#### Response (Sucesso - 200)
```json
{
  "sucesso": true,
  "mensagem": "Login realizado com sucesso",
  "dados": {
    "usuario": {
      "id": 1,
      "nome": "João Silva",
      "email": "usuario@exemplo.com"
    },
    "token": "1|abcdef123456...",
    "tipo_token": "Bearer",
    "expira_em": "2026-11-27T23:17:01.000000Z"
  }
}
```

#### Response (Erro - 401)
```json
{
  "sucesso": false,
  "mensagem": "Email ou senha incorretos"
}
```

---

### 2. Logout
**POST** `/api/v1/logout`

Faz logout e revoga o token atual.

**Requer autenticação com token Bearer**

#### Response (Sucesso - 200)
```json
{
  "sucesso": true,
  "mensagem": "Logout realizado com sucesso"
}
```

---

### 3. Obter Usuário Autenticado (Me)
**GET** `/api/v1/me`

Retorna informações do usuário autenticado.

**Requer autenticação com token Bearer**

#### Response (Sucesso - 200)
```json
{
  "sucesso": true,
  "mensagem": "Usuário autenticado recuperado com sucesso",
  "dados": {
    "id": 1,
    "nome": "João Silva",
    "email": "usuario@exemplo.com",
    "email_verificado_em": "2026-11-26T20:00:00.000000Z",
    "criado_em": "2026-11-25T10:00:00.000000Z"
  }
}
```

---

### 4. Solicitar Recuperação de Senha
**POST** `/api/v1/recuperar-senha`

Solicita envio de link de recuperação de senha.

#### Request
```json
{
  "email": "usuario@exemplo.com"
}
```

#### Response (Sucesso - 200)
```json
{
  "sucesso": true,
  "mensagem": "Email de recuperação enviado com sucesso",
  "dados": {}
}
```

**Nota**: Em modo debug, o `dados` conterá o link de recuperação:
```json
{
  "dados": {
    "link_recuperacao": "http://frontend.local/recuperar-senha?email=usuario%40exemplo.com&token=abc123..."
  }
}
```

#### Response (Erro - 422)
```json
{
  "sucesso": false,
  "mensagem": "Validação falhou",
  "erros": {
    "email": ["Email não encontrado em nosso sistema"]
  }
}
```

---

### 5. Validar Token de Recuperação
**POST** `/api/v1/validar-token-recuperacao`

Valida se o token de recuperação é válido e não expirou.

#### Request
```json
{
  "email": "usuario@exemplo.com",
  "token": "abc123def456..."
}
```

#### Response (Sucesso - 200)
```json
{
  "sucesso": true,
  "mensagem": "Token válido",
  "dados": {
    "email": "usuario@exemplo.com"
  }
}
```

#### Response (Erro - 410)
```json
{
  "sucesso": false,
  "mensagem": "Token expirado. Solicite um novo."
}
```

---

### 6. Redefinir Senha
**POST** `/api/v1/redefinir-senha`

Redefine a senha usando token de recuperação. O token é válido por 60 minutos.

#### Request
```json
{
  "email": "usuario@exemplo.com",
  "token": "abc123def456...",
  "senha": "nova_senha_8_caracteres",
  "senha_confirmation": "nova_senha_8_caracteres"
}
```

#### Response (Sucesso - 200)
```json
{
  "sucesso": true,
  "mensagem": "Senha redefinida com sucesso"
}
```

#### Response (Erro - 410)
```json
{
  "sucesso": false,
  "mensagem": "Token expirado. Solicite um novo."
}
```

**Nota**: Todos os tokens do usuário são revogados após redefinição de senha.

---

### 7. Alterar Senha (Autenticado)
**POST** `/api/v1/alterar-senha`

Altera a senha do usuário autenticado.

**Requer autenticação com token Bearer**

#### Request
```json
{
  "senha_atual": "senha_atual",
  "senha_nova": "nova_senha_8_caracteres",
  "senha_nova_confirmation": "nova_senha_8_caracteres"
}
```

#### Response (Sucesso - 200)
```json
{
  "sucesso": true,
  "mensagem": "Senha alterada com sucesso"
}
```

#### Response (Erro - 401)
```json
{
  "sucesso": false,
  "mensagem": "Senha atual está incorreta"
}
```

---

### 8. Renovar Token
**POST** `/api/v1/renovar-token`

Revoga o token atual e emite um novo token com 24 horas de validade.

**Requer autenticação com token Bearer**

#### Response (Sucesso - 200)
```json
{
  "sucesso": true,
  "mensagem": "Token renovado com sucesso",
  "dados": {
    "token": "2|xyz789...",
    "tipo_token": "Bearer",
    "expira_em": "2026-11-28T23:17:01.000000Z"
  }
}
```

---

### 9. Revogar Todos os Tokens
**POST** `/api/v1/revogar-todos-tokens`

Revoga todos os tokens do usuário autenticado (logout de todos os dispositivos).

**Requer autenticação com token Bearer**

#### Response (Sucesso - 200)
```json
{
  "sucesso": true,
  "mensagem": "Todos os tokens foram revogados com sucesso"
}
```

---

## Autenticação com Token Bearer

Para fazer requisições em endpoints protegidos, inclua o header:

```
Authorization: Bearer {token_do_usuario}
```

### Exemplo com cURL
```bash
curl -X GET http://localhost:8000/api/v1/me \
  -H "Authorization: Bearer 1|abcdef123456..." \
  -H "Accept: application/json"
```

### Exemplo com Axios (JavaScript)
```javascript
const token = localStorage.getItem('token');
const response = await axios.get('http://localhost:8000/api/v1/me', {
  headers: {
    'Authorization': `Bearer ${token}`
  }
});
```

---

## Fluxo Completo de Autenticação

### 1. Login
```bash
curl -X POST http://localhost:8000/api/v1/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "usuario@exemplo.com",
    "password": "senha123"
  }'
```

**Salve o token retornado** para usar em requisições autenticadas.

### 2. Usar Token em Requisições Protegidas
```bash
curl -X GET http://localhost:8000/api/v1/me \
  -H "Authorization: Bearer {token_salvo}"
```

### 3. Logout
```bash
curl -X POST http://localhost:8000/api/v1/logout \
  -H "Authorization: Bearer {token_salvo}"
```

---

## Fluxo de Recuperação de Senha

### Passo 1: Solicitar Recuperação
```bash
curl -X POST http://localhost:8000/api/v1/recuperar-senha \
  -H "Content-Type: application/json" \
  -d '{
    "email": "usuario@exemplo.com"
  }'
```

O link será gerado (em modo debug, retornado na resposta):
```
http://frontend.local/recuperar-senha?email=usuario%40exemplo.com&token=abc123...
```

### Passo 2: Validar Token (Opcional)
Antes de redirecionar para o formulário de redefinição:
```bash
curl -X POST http://localhost:8000/api/v1/validar-token-recuperacao \
  -H "Content-Type: application/json" \
  -d '{
    "email": "usuario@exemplo.com",
    "token": "abc123..."
  }'
```

### Passo 3: Redefinir Senha
```bash
curl -X POST http://localhost:8000/api/v1/redefinir-senha \
  -H "Content-Type: application/json" \
  -d '{
    "email": "usuario@exemplo.com",
    "token": "abc123...",
    "senha": "nova_senha_segura",
    "senha_confirmation": "nova_senha_segura"
  }'
```

---

## Configurações Importantes

### Variáveis de Ambiente

No arquivo `.env`:

```env
# Frontend URL para links de recuperação
APP_FRONTEND_URL=http://frontend.local

# Duração do token (em horas)
# Padrão: 24 horas
# Modificar no controlador: now()->addHours(24)

# Debug (mostrar erros e links em respostas)
APP_DEBUG=true  # Produção: false
```

---

## Códigos de Status HTTP

| Código | Significado |
|--------|------------|
| 200 | Sucesso |
| 201 | Criado com sucesso |
| 400 | Requisição inválida |
| 401 | Não autenticado / Senha incorreta |
| 403 | Acesso proibido (ex: email não verificado) |
| 404 | Recurso não encontrado |
| 410 | Token expirado |
| 422 | Validação falhou |
| 500 | Erro interno do servidor |

---

## Validações

### Login
- Email é obrigatório e deve ser um email válido
- Senha é obrigatória e deve ter no mínimo 6 caracteres
- Email e senha devem estar corretos
- Email deve estar verificado

### Recuperação de Senha
- Email é obrigatório e deve existir no sistema

### Redefinição de Senha
- Email é obrigatório e deve existir
- Token é obrigatório e deve ser válido
- Nova senha é obrigatória e deve ter no mínimo 8 caracteres
- Senhas devem ser idênticas (confirmação)
- Token expira em 60 minutos

### Alteração de Senha
- Senha atual é obrigatória e deve estar correta
- Nova senha é obrigatória e deve ter no mínimo 8 caracteres
- Senhas devem ser idênticas (confirmação)
- Nova senha não pode ser igual à senha atual

---

## Segurança

✅ **Implementações de Segurança:**

1. **Tokens com Expiração**: Cada token expira em 24 horas
2. **Hash de Senhas**: Senhas são hasheadas com bcrypt
3. **Hash de Tokens**: Tokens de recuperação são hasheados no banco de dados
4. **Revogação de Tokens**: Suporte completo para revogação de tokens
5. **Validação de Email**: Email deve estar verificado para fazer login
6. **Proteção contra Força Bruta**: Recomenda-se implementar rate limiting
7. **HTTPS Obrigatório**: Em produção, sempre use HTTPS

---

## Integração com Frontend

### React / Vue / Angular

```javascript
// Login
const login = async (email, password) => {
  const response = await fetch('http://api.local/api/v1/login', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json'
    },
    body: JSON.stringify({ email, password })
  });
  
  const data = await response.json();
  
  if (data.sucesso) {
    localStorage.setItem('token', data.dados.token);
    return data.dados.usuario;
  }
  
  throw new Error(data.mensagem);
};

// Usar token em requisições
const makeAuthenticatedRequest = async (url, options = {}) => {
  const token = localStorage.getItem('token');
  
  return fetch(url, {
    ...options,
    headers: {
      ...options.headers,
      'Authorization': `Bearer ${token}`
    }
  });
};

// Logout
const logout = async () => {
  await makeAuthenticatedRequest('http://api.local/api/v1/logout', {
    method: 'POST'
  });
  
  localStorage.removeItem('token');
};
```

---

## Troubleshooting

### "Email ou senha incorretos"
- Verifique se o email e senha estão corretos
- Certifique-se de que o usuário existe
- O email deve estar verificado

### "Token inválido ou expirado"
- O token pode ter expirado (24 horas)
- Solicite um novo token com `/renovar-token` ou faça login novamente
- Verifique se o token está sendo enviado corretamente no header

### "Email não verificado"
- O usuário deve verificar seu email antes de fazer login
- Implemente um endpoint de verificação de email

### "Senha atual incorreta"
- Digite a senha atual corretamente
- Certifique-se de usar o usuário correto

---

## Próximos Passos

1. **Implementar Email**: Configurar envio de emails com Laravel Mail
2. **Rate Limiting**: Adicionar proteção contra força bruta
3. **Two-Factor Authentication**: Implementar autenticação em dois fatores
4. **Social Login**: Adicionar login com redes sociais
5. **Auditoria**: Log de tentativas de login e mudanças de senha

---

## Suporte

Para dúvidas ou problemas, consulte:
- Documentação do Laravel: https://laravel.com/docs
- Laravel Sanctum: https://laravel.com/docs/sanctum
- Projeto: `/Users/diegosilva/Desktop/Projetos/naja/piloto-api`
