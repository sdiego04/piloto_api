# 🔐 Domínio de Autenticação

## 📌 Visão Geral Rápida

Este é um **domínio DDD completo** de autenticação implementado em **Laravel com padrões SOLID**. Inclui:

- ✅ **8 arquivos PHP** com arquitetura profissional
- ✅ **9 endpoints REST** totalmente funcionais
- ✅ **Banco de dados** otimizado com índices
- ✅ **Código TypeScript/React** pronto para usar
- ✅ **Documentação completa** com exemplos

## 🚀 Comece em 1 Minuto

```bash
# 1. Executar migração
php artisan migrate

# 2. Testar no Postman
POST http://localhost:8000/api/v1/autenticacao/login
{
  "usuarioId": 1,
  "senha": "senha123"
}
```

Pronto! Você terá um token de autenticação válido por 24 horas.

## 📚 Arquivos Importantes

| Arquivo | Propósito |
|---------|-----------|
| `INICIO_RAPIDO_AUTENTICACAO.md` | 👈 **COMECE AQUI** - Guia rápido |
| `AUTENTICACAO_API_DOCS.md` | 📖 Documentação de endpoints |
| `AUTENTICACAO_ARQUITETURA.md` | 🏗️ Padrões DDD/SOLID explicados |
| `AUTENTICACAO_FRONTEND_INTEGRATION.md` | 💻 Código React/TypeScript |
| `CHECKLIST_AUTENTICACAO.md` | ✅ Lista de tudo que foi feito |

## 🎯 Endpoints

```
POST   /autenticacao/registrar            → Criar autenticação
POST   /autenticacao/login                → Login (gera token)
GET    /autenticacao                      → Listar paginado
GET    /autenticacao/{id}                 → Obter por ID
GET    /autenticacao/usuario/{usuarioId}  → Obter por usuário
PUT    /autenticacao/{id}/senha           → Alterar senha
PUT    /autenticacao/{id}/ativar          → Ativar
PUT    /autenticacao/{id}/desativar       → Desativar
DELETE /autenticacao/{id}                 → Deletar
```

## 💡 Exemplo de Uso (Frontend)

```typescript
import AutenticacaoService from './services/autenticacaoService';

// Login
const token = await AutenticacaoService.login(usuarioId, senha);

// Verificar se está autenticado
if (AutenticacaoService.isAuthenticated()) {
  <Dashboard />
} else {
  <LoginPage />
}

// Logout
AutenticacaoService.logout();
```

## 🏗️ Arquitetura DDD

```
Domínio/Autenticacao/
├── ValueObjects/
│   ├── Senha (encapsula hash BCRYPT)
│   └── Token (gerencia geração e validação)
├── Entidades/
│   └── Autenticacao (agregado raiz)
├── Contratos/
│   └── RepositorioAutenticacao (interface)
├── Infraestrutura/
│   └── RepositorioAutenticacaoDB (implementação)
├── Servicos/
│   ├── ServicoDominioCriarAutenticacao
│   └── ServicoDominioLoginAutenticacao
└── DTOS/
    └── AutenticacaoDTO
```

## 🔐 Segurança

- ✅ Senhas: Hash com BCRYPT
- ✅ Tokens: Aleatórios com `random_bytes(32)`
- ✅ Expiração: 24 horas
- ✅ Validação: Input validation em todos endpoints
- ✅ HTTPS: Use em produção

## 📊 Padrões Implementados

| Padrão | Descrição |
|--------|-----------|
| **DDD** | Código focado em regras de negócio |
| **SOLID** | Código limpo e mantível |
| **Repository** | Abstração de dados |
| **Service Layer** | Lógica de aplicação |
| **DTO** | Transferência segura de dados |
| **Dependency Injection** | Acoplamento reduzido |

## ❓ Dúvidas Frequentes

**P: Um usuário pode ter múltiplas autenticações?**  
R: Não, é 1:1 (um usuário = uma autenticação)

**P: Por quanto tempo o token é válido?**  
R: 24 horas (configurável em `ValueObjects/Token.php`)

**P: Como recuperar uma senha perdida?**  
R: Resetando via `PUT /autenticacao/{id}/senha`

## 📞 Precisa de Ajuda?

1. Leia: `INICIO_RAPIDO_AUTENTICACAO.md`
2. Consulte: `AUTENTICACAO_API_DOCS.md`
3. Estude: `AUTENTICACAO_ARQUITETURA.md`

---

**Status**: ✅ Pronto para Produção
