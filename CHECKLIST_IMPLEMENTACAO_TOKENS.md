# ✅ Checklist: Implementação Access Token + Refresh Token

## 🎯 Fase 1: Domínio (CONCLUÍDO ✅)

- [x] Criar `RefreshToken.php` ValueObject
- [x] Atualizar `Autenticacao.php` com suporte a refresh token
- [x] Reduzir duração do `Token.php` para 15 minutos
- [x] Atualizar `ServicoDominioLoginAutenticacao.php` para retornar ambos tokens
- [x] Criar `ServicoDominioRenovarAccessToken.php`
- [x] Criar `ServicoDominioLogoutAutenticacao.php`
- [x] Atualizar `RepositorioAutenticacao.php` interface
- [x] Implementar novos métodos em `RepositorioAutenticacaoDB.php`
- [x] Atualizar `AutenticacaoDTO.php`
- [x] Criar migration para adicionar colunas
- [x] Executar migration ✅

## 🧪 Fase 2: Testes (CONCLUÍDO ✅)

- [x] Criar `AutenticacaoEntityTest.php`
- [x] 13 testes unitários implementados
- [x] Todos os testes passando ✅
- [ ] Criar testes de integração para endpoints

## 📚 Fase 3: Documentação (CONCLUÍDO ✅)

- [x] Criar `ANALISE_TOKENS_REFRESH_ACCESS.md`
- [x] Criar `GUIA_ACCESS_REFRESH_TOKEN.md`
- [x] Criar `IMPLEMENTACAO_TOKENS_COMPLETA.md`
- [x] Criar `RESUMO_RAPIDO_TOKENS.md`
- [x] Criar exemplo de `AutenticacaoController.php`
- [x] Criar exemplo de rotas `api.example.php`
- [x] Criar exemplo de middleware `ValidarAccessToken.php.example`

## 🚀 Fase 4: Implementação do Controller (A FAZER)

- [ ] Criar arquivo `app/Http/Controllers/Api/AutenticacaoController.php`
  - [ ] Copiar/adaptar do `AutenticacaoController.php.example`
  - [ ] Implementar validações
  - [ ] Adicionar tratamento de exceções

```bash
# Colar em: app/Http/Controllers/Api/AutenticacaoController.php
cp app/Http/Controllers/Api/AutenticacaoController.php.example \
   app/Http/Controllers/Api/AutenticacaoController.php
```

## 🛣️ Fase 5: Rotas (A FAZER)

- [ ] Adicionar rotas ao `routes/api.php`
  - [ ] POST `/api/v1/login`
  - [ ] POST `/api/v1/refresh-token`
  - [ ] POST `/api/v1/logout`
  - [ ] GET `/api/v1/perfil` (rota protegida, exemplo)

```php
// Referência em: routes/api.example.php
// Adicionar as rotas ao routes/api.php
```

## 🔐 Fase 6: Middleware (A FAZER)

- [ ] Criar arquivo `app/Http/Middleware/ValidarAccessToken.php`
  - [ ] Copiar/adaptar do `ValidarAccessToken.php.example`
  - [ ] Implementar validação de token
  - [ ] Integrar com repositório

```bash
# Colar em: app/Http/Middleware/ValidarAccessToken.php
cp app/Http/Middleware/ValidarAccessToken.php.example \
   app/Http/Middleware/ValidarAccessToken.php
```

- [ ] Registrar middleware em `app/Http/Kernel.php`

```php
// No array $routeMiddleware:
'auth:api' => \App\Http\Middleware\ValidarAccessToken::class,
```

## 🧪 Fase 7: Testes de Integração (A FAZER)

- [ ] Testar endpoint `/api/v1/login`
  - [ ] Verificar se retorna access_token
  - [ ] Verificar se retorna refresh_token
  - [ ] Verificar se retorna expires_in correto
  - [ ] Testar com credenciais inválidas

- [ ] Testar endpoint `/api/v1/refresh-token`
  - [ ] Verificar renovação com refresh token válido
  - [ ] Verificar erro com refresh token expirado
  - [ ] Verificar erro com refresh token revogado

- [ ] Testar endpoint `/api/v1/logout`
  - [ ] Verificar se revoga refresh token
  - [ ] Verificar se refresh token não funciona após logout

- [ ] Testar rota protegida com middleware
  - [ ] Requisição com access token válido = 200 OK
  - [ ] Requisição sem token = 401 Unauthorized
  - [ ] Requisição com token expirado = 401 Unauthorized
  - [ ] Requisição com token inválido = 401 Unauthorized

## 📱 Fase 8: Frontend (A FAZER)

- [ ] Atualizar cliente HTTP para novo formato de resposta
- [ ] Implementar armazenamento de tokens (localStorage/sessionStorage)
- [ ] Implementar renovação automática de access token
- [ ] Implementar interceptor HTTP para adicionar token
- [ ] Implementar logout completo
- [ ] Atualizar exemplos de requisições

## 📖 Fase 9: Documentação API (A FAZER)

- [ ] Adicionar endpoints ao Swagger/OpenAPI
- [ ] Documentar campos de resposta
- [ ] Documentar campos de erro
- [ ] Adicionar exemplos de requisições
- [ ] Adicionar exemplos de respostas

## ✨ Fase 10: Limpeza e Verificação Final (A FAZER)

- [ ] Remover arquivos `.example` ou mover para documentação
- [ ] Verificar se todos os imports estão corretos
- [ ] Executar linter/código formatter
- [ ] Executar teste completo de integração
- [ ] Verificar performance (time queries)
- [ ] Adicionar logs/debugging se necessário

---

## 📋 Ordem Recomendada de Execução

```
1. Domínio ✅ (CONCLUÍDO)
   └─ 13 testes passando

2. Controller 👈 PRÓXIMO
   └─ Copiar e adaptar AutenticacaoController.php

3. Rotas
   └─ Adicionar rotas ao routes/api.php

4. Middleware
   └─ Criar e registrar ValidarAccessToken

5. Testes de Integração
   └─ Validar endpoints com Postman/teste

6. Frontend
   └─ Adaptar cliente para novo formato

7. Documentação API
   └─ Atualizar Swagger

8. Verificação Final
   └─ Testes completos e limpeza
```

---

## 🔧 Comandos Úteis

```bash
# Executar testes de domínio
php artisan test tests/Unit/Dominio/Autenticacao/AutenticacaoEntityTest.php

# Executar todos os testes
php artisan test

# Linter (se configurado)
./vendor/bin/phpstan analyse app/Dominio/Autenticacao

# Formatter
./vendor/bin/php-cs-fixer fix app/Dominio/Autenticacao

# Ver migrations executadas
php artisan migrate:status
```

---

## 🎯 Próxima Tarefa Imediata

**→ Implementar o Controller (`AutenticacaoController.php`)**

```bash
# 1. Copiar arquivo de exemplo
cp app/Http/Controllers/Api/AutenticacaoController.php.example \
   app/Http/Controllers/Api/AutenticacaoController.php

# 2. Verificar se existe diretório Api/
# Se não existir, criar:
mkdir -p app/Http/Controllers/Api

# 3. Testar se Controller está correto
php artisan tinker
```

---

## ✅ Validação Final

Quando tudo estiver implementado, fazer:

```bash
# 1. Teste de Login
curl -X POST http://localhost:8000/api/v1/login \
  -H "Content-Type: application/json" \
  -d '{"usuario_id": 1, "senha": "senha123"}'

# Resposta esperada:
# {
#   "access_token": "...",
#   "access_token_expires_in": 900,
#   "refresh_token": "...",
#   "refresh_token_expires_in": 604800,
#   "token_type": "Bearer"
# }

# 2. Teste de Requisição Autenticada
curl -X GET http://localhost:8000/api/v1/perfil \
  -H "Authorization: Bearer <access_token>"

# Resposta esperada:
# {
#   "sucesso": true,
#   "dados": {
#     "id": 1,
#     "nome": "...",
#     "email": "..."
#   }
# }

# 3. Teste de Renovação
curl -X POST http://localhost:8000/api/v1/refresh-token \
  -H "Content-Type: application/json" \
  -d '{"refresh_token": "..."}'

# Resposta esperada: Novo access_token

# 4. Teste de Logout
curl -X POST http://localhost:8000/api/v1/logout \
  -H "Content-Type: application/json" \
  -d '{"usuario_id": 1}'

# Resposta esperada:
# {
#   "message": "Logout realizado com sucesso"
# }
```

---

## 📞 Suporte

Se encontrar problemas:

1. Verifique os testes passam: `php artisan test`
2. Leia a documentação: `GUIA_ACCESS_REFRESH_TOKEN.md`
3. Verifique os exemplos: `*.example` files
4. Verifique o banco de dados: `php artisan tinker` → `DB::table('autenticacoes')->first()`

---

**Status Atual**: 🟢 **Fase 1-3 Completas** | 🟡 **Fase 4+ Pendentes**

**Próximo Passo**: Implementar Controller ✍️
