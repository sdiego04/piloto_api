# Quick Start - Autenticação API

## 1️⃣ Verificar Instalação

```bash
# Dentro da pasta do projeto
cd /Users/diegosilva/Desktop/Projetos/naja/piloto-api

# Executar todos os testes de autenticação
php artisan test tests/Feature/LoginTest.php
```

**Resultado esperado:** ✅ 20 passed

---

## 2️⃣ Iniciar o Servidor

```bash
# Terminal 1 - Iniciar servidor Laravel
php artisan serve
# Acesso em: http://localhost:8000
```

---

## 3️⃣ Criar Usuário de Teste

```bash
# Terminal 2 - Usar Tinker
php artisan tinker

# Dentro do tinker:
$user = \App\Models\User::factory()->create([
  'email' => 'teste@example.com',
  'password' => bcrypt('password123'),
  'email_verified_at' => now()
]);

exit
```

---

## 4️⃣ Testar Endpoints com cURL

### A. Login

```bash
curl -X POST http://localhost:8000/api/v1/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "teste@example.com",
    "password": "password123"
  }'
```

**Resposta (copiar o token):**
```json
{
  "sucesso": true,
  "mensagem": "Login realizado com sucesso",
  "dados": {
    "usuario": {
      "id": 1,
      "nome": "...",
      "email": "teste@example.com"
    },
    "token": "1|abcdef...",
    "tipo_token": "Bearer",
    "expira_em": "..."
  }
}
```

### B. Usar Token (substitua {TOKEN})

```bash
TOKEN="1|abcdef..."

# Obter dados do usuário
curl -X GET http://localhost:8000/api/v1/me \
  -H "Authorization: Bearer $TOKEN"
```

### C. Logout

```bash
curl -X POST http://localhost:8000/api/v1/logout \
  -H "Authorization: Bearer $TOKEN"
```

---

## 5️⃣ Fluxo de Recuperação de Senha

### Passo 1: Solicitar Recuperação

```bash
curl -X POST http://localhost:8000/api/v1/recuperar-senha \
  -H "Content-Type: application/json" \
  -d '{"email": "teste@example.com"}'
```

**Resposta (em modo debug):**
```json
{
  "dados": {
    "link_recuperacao": "http://frontend.local/recuperar-senha?email=teste%40example.com&token=abc123..."
  }
}
```

### Passo 2: Validar Token

```bash
TOKEN_RESET="abc123..."

curl -X POST http://localhost:8000/api/v1/validar-token-recuperacao \
  -H "Content-Type: application/json" \
  -d '{
    "email": "teste@example.com",
    "token": "'$TOKEN_RESET'"
  }'
```

### Passo 3: Redefinir Senha

```bash
curl -X POST http://localhost:8000/api/v1/redefinir-senha \
  -H "Content-Type: application/json" \
  -d '{
    "email": "teste@example.com",
    "token": "'$TOKEN_RESET'",
    "senha": "nova_senha_123",
    "senha_confirmation": "nova_senha_123"
  }'
```

---

## 6️⃣ Integração com Frontend

### React (exemplo)

```javascript
// 1. Login
const response = await fetch('http://localhost:8000/api/v1/login', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({
    email: 'teste@example.com',
    password: 'password123'
  })
});

const data = await response.json();
const token = data.dados.token;

// 2. Guardar token
localStorage.setItem('authToken', token);

// 3. Usar em requisições
const meResponse = await fetch('http://localhost:8000/api/v1/me', {
  headers: {
    'Authorization': `Bearer ${token}`
  }
});

// 4. Logout
await fetch('http://localhost:8000/api/v1/logout', {
  method: 'POST',
  headers: {
    'Authorization': `Bearer ${token}`
  }
});

localStorage.removeItem('authToken');
```

---

## 7️⃣ Testar no Postman

1. **Criar Collection** → "Autenticação API"

2. **Criar Environment** com variáveis:
   - `base_url`: `http://localhost:8000`
   - `api_v`: `v1`
   - `token`: (deixar vazio - será preenchido)

3. **Requests:**

#### Login (POST)
```
{{base_url}}/api/{{api_v}}/login
Body (JSON):
{
  "email": "teste@example.com",
  "password": "password123"
}

Script (Tests):
var jsonData = pm.response.json();
pm.environment.set("token", jsonData.dados.token);
```

#### Me (GET)
```
{{base_url}}/api/{{api_v}}/me
Headers:
Authorization: Bearer {{token}}
```

#### Logout (POST)
```
{{base_url}}/api/{{api_v}}/logout
Headers:
Authorization: Bearer {{token}}
```

---

## 8️⃣ Verificar Logs

```bash
# Ver logs em tempo real
tail -f storage/logs/laravel.log

# Ou buscar por erros
grep -i error storage/logs/laravel.log
```

---

## 🔧 Troubleshooting

### Erro: "Call to undefined method createToken()"
✅ **Solução:** Verifique se o User model tem `use HasApiTokens;`

### Erro: "CORS"
✅ **Solução:** Configure no `.env`:
```env
SANCTUM_STATEFUL_DOMAINS=localhost,localhost:3000
```

### Erro: "Database error"
✅ **Solução:** Execute as migrações:
```bash
php artisan migrate
```

### Erro: "401 Unauthorized"
✅ **Solução:** Verifique se o token está sendo enviado corretamente:
```
Authorization: Bearer {token_aqui}
```

---

## 📚 Documentação Completa

Consulte os arquivos:
- 📖 `AUTENTICACAO_LOGIN_GUIA.md` - Guia técnico completo
- 📖 `AUTENTICACAO_EXEMPLOS_USO.md` - Exemplos em várias linguagens
- 📖 `CHECKLIST_LOGIN_IMPLEMENTACAO.md` - Checklist de funcionalidades

---

## ✅ Checklist de Uso

- [ ] Servidor está rodando (`php artisan serve`)
- [ ] Usuário de teste foi criado
- [ ] Consegui fazer login e obter token
- [ ] Consegui usar o token em requisições
- [ ] Consegui fazer logout
- [ ] Consegui solicitar recuperação de senha
- [ ] Consegui redefinir senha
- [ ] Consegui alterar senha (autenticado)
- [ ] Consegui renovar token

---

## 🚀 Próximos Passos

1. **Implementar no Frontend** - Use os exemplos em AUTENTICACAO_EXEMPLOS_USO.md
2. **Adicionar Email** - Configure Laravel Mail para envio de emails
3. **Rate Limiting** - Proteja contra força bruta
4. **Verificação de Email** - Implemente verificação de email
5. **2FA** - Adicione autenticação em dois fatores

---

## 📞 Dúvidas?

Consulte:
1. Os arquivos de documentação
2. Os exemplos de código em várias linguagens
3. Os testes em `tests/Feature/LoginTest.php`
4. Os logs em `storage/logs/laravel.log`

---

**🎉 Pronto para usar! Aproveite!**
