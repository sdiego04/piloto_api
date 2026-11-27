# Domínio de Autenticação - Arquitetura DDD + SOLID

## 📋 Visão Geral

A implementação do domínio de Autenticação segue rigorosamente os princípios de **Domain-Driven Design (DDD)** e **SOLID**, criando uma arquitetura robusta, testável e facilmente manutenível.

---

## 🏗️ Estrutura de Diretórios

```
app/Dominio/Autenticacao/
├── Entidades/
│   └── Autenticacao.php              # Entidade agregada principal
├── ValueObjects/
│   ├── Senha.php                     # VO para gerenciar hash seguro
│   └── Token.php                     # VO para geração e validação de tokens
├── Contratos/
│   └── RepositorioAutenticacao.php   # Interface (Abstração)
├── Servicos/
│   ├── ServicoDominioCriarAutenticacao.php      # Serviço de domínio: criar auth
│   └── ServicoDominioLoginAutenticacao.php      # Serviço de domínio: login
├── Infraestrutura/
│   └── RepositorioAutenticacaoDB.php            # Implementação do repositório
├── DTOS/
│   └── AutenticacaoDTO.php           # Data Transfer Object
└── Contratos/
    └── RepositorioAutenticacao.php   # Interface do repositório
```

---

## 🔑 Componentes Principais

### 1. **Value Objects (Objetos de Valor)**

#### **Senha** (`ValueObjects/Senha.php`)
- **Responsabilidade**: Encapsular lógica de hash seguro
- **Características**:
  - Usa BCRYPT para hash
  - Valida comprimento mínimo (6 caracteres)
  - Oferece método para verificação
  - Nunca expõe a senha em texto plano

```php
$senha = Senha::criar('minhaSenha123');
$senha->verificar('minhaSenha123'); // true
$senha->getHash();                   // hash bcrypt
```

#### **Token** (`ValueObjects/Token.php`)
- **Responsabilidade**: Gerenciar ciclo de vida de tokens
- **Características**:
  - Gera tokens aleatórios e seguros
  - Controla expiração (24 horas)
  - Verifica validade
  - Imutável após criação

```php
$token = Token::gerar();
$token->estaExpirado();      // false
$token->getValor();          // string token
$token->getDataExpiracao();  // DateTime
```

---

### 2. **Entidades**

#### **Autenticacao** (`Entidades/Autenticacao.php`)
- **Responsabilidade**: Agregado raiz do domínio
- **Características**:
  - Encapsula senha (Value Object)
  - Encapsula token (Value Object)
  - Gerencia estado (ativo/inativo)
  - Controla ciclo de vida
  - Implementa regras de negócio

```php
// Criar nova autenticação
$auth = Autenticacao::criar($usuarioId, 'senha123');

// Gerar token (login)
$token = $auth->gerarToken();

// Alterar senha
$auth->alterarSenha('novaSenha456');

// Desativar/Ativar
$auth->desativar();
$auth->ativar();
```

**Regras de Negócio Implementadas:**
- ✅ Uma autenticação por usuário
- ✅ Token gerado automaticamente no login
- ✅ Token expira em 24 horas
- ✅ Alterar senha limpa o token
- ✅ Não é possível alterar senha se inativo

---

### 3. **Serviços de Domínio**

#### **ServicoDominioCriarAutenticacao**
- **Responsabilidade**: Orquestrar criação de autenticação
- **Regras**:
  - Valida se usuário já possui autenticação
  - Cria entidade
  - Persiste via repositório
  - Lança exceções de domínio

#### **ServicoDominioLoginAutenticacao**
- **Responsabilidade**: Orquestrar processo de login
- **Regras**:
  - Valida existência da autenticação
  - Verifica se está ativa
  - Verifica senha
  - Gera e persiste token
  - Retorna token + data de expiração

---

### 4. **Repositório (Contrato)**

#### **RepositorioAutenticacao** (`Contratos/RepositorioAutenticacao.php`)
- **Padrão**: Repository Pattern
- **Responsabilidade**: Abstração para persistência
- **Métodos**:
  - `salvar()` - Insert
  - `atualizar()` - Update
  - `obterPorId()` - Get by ID
  - `obterPorUsuarioId()` - Get by User ID
  - `obterPorToken()` - Get by Token
  - `deletar()` - Delete
  - `listar()` - List com paginação
  - `contar()` - Count

---

### 5. **Implementação do Repositório**

#### **RepositorioAutenticacaoDB** (`Infraestrutura/RepositorioAutenticacaoDB.php`)
- **Implementação**: Usa Laravel Query Builder
- **Responsabilidade**: Mapear entre banco e entidade
- **Características**:
  - Implementa interface `RepositorioAutenticacao`
  - Mapeia registros do BD para entidades
  - Extrai dados de entidades para persistência
  - Independente de ORM (pode trocar facilmente)

---

### 6. **DTO (Data Transfer Object)**

#### **AutenticacaoDTO** (`DTOS/AutenticacaoDTO.php`)
- **Responsabilidade**: Transferir dados entre camadas
- **Características**:
  - Sem lógica de negócio
  - Apenas estrutura de dados
  - Métodos de conversão (fromArray, toArray)
  - Tipagem forte

---

## 🔄 Fluxos de Uso

### **Fluxo 1: Registrar Novo Usuário com Autenticação**

```
POST /api/v1/autenticacao/registrar
│
├─> Controller valida entrada
│
├─> ServicoDominioCriarAutenticacao.executar()
│   ├─> Valida se usuário já possui auth
│   ├─> Autenticacao::criar()
│   └─> Repositorio.salvar()
│
└─> Retorna resultado
```

---

### **Fluxo 2: Login (Gerar Token)**

```
POST /api/v1/autenticacao/login
│
├─> Controller valida entrada
│
├─> ServicoDominioLoginAutenticacao.executar()
│   ├─> Repositorio.obterPorUsuarioId()
│   ├─> Verifica se ativa
│   ├─> $auth->verificarSenha()
│   ├─> $auth->gerarToken()
│   └─> Repositorio.atualizar()
│
└─> Retorna token + expiração
```

---

### **Fluxo 3: Alterar Senha**

```
PUT /api/v1/autenticacao/{id}/senha
│
├─> Controller valida entrada e atual
│
├─> Repositorio.obterPorId()
├─> $auth->verificarSenha(senhaAtual)
├─> $auth->alterarSenha(novaSenha)
│   ├─> Gera novo hash
│   └─> Limpa token
├─> Repositorio.atualizar()
│
└─> Confirma sucesso
```

---

## 📊 Padrões SOLID Aplicados

### **S - Single Responsibility Principle** ✅
Cada classe tem uma única responsabilidade:
- `Senha` → Apenas hash de senhas
- `Token` → Apenas geração/validação de tokens
- `Autenticacao` → Apenas lógica de autenticação
- `RepositorioAutenticacao` → Apenas persistência
- Controllers → Apenas HTTP

### **O - Open/Closed Principle** ✅
Aberto para extensão, fechado para modificação:
- Interface `RepositorioAutenticacao` permite novas implementações
- Fácil adicionar novos serviços de domínio
- Fácil estender tipos de tokens

### **L - Liskov Substitution Principle** ✅
Implementações podem ser substituídas:
- `RepositorioAutenticacaoDB` implementa `RepositorioAutenticacao`
- Fácil trocar para MongoDB, Redis, etc.

### **I - Interface Segregation Principle** ✅
Interfaces específicas e concisas:
- `RepositorioAutenticacao` não força implementação de métodos desnecessários
- Cada interface tem propósito claro

### **D - Dependency Inversion Principle** ✅
Depende de abstrações, não de implementações:
- Controllers injetam `RepositorioAutenticacao` (interface)
- Serviços recebem repositório via construtor
- ServiceProvider conecta abstração à implementação

---

## 🔐 Segurança

### **Implementado:**
- ✅ Senhas com BCRYPT (PHP nativo)
- ✅ Tokens aleatórios (random_bytes)
- ✅ Tokens com expiração (24h)
- ✅ Validação de entrada em Controllers
- ✅ Regras de negócio na entidade
- ✅ Erros genéricos em respostas públicas

### **Recomendações Adicionais:**
- 🔒 Usar HTTPS em produção
- 🔒 Implementar rate limiting
- 🔒 Adicionar auditoria de login
- 🔒 Implementar 2FA opcional
- 🔒 Usar variáveis de ambiente para secrets

---

## 🗄️ Banco de Dados

### **Tabela: `autenticacoes`**
```sql
CREATE TABLE autenticacoes (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    usuario_id BIGINT UNIQUE NOT NULL,
    senha_hash VARCHAR(255) NOT NULL,
    token VARCHAR(255) NULLABLE,
    data_expiracao_token DATETIME NULLABLE,
    ativo BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_usuario_id (usuario_id),
    INDEX idx_token (token)
);
```

---

## 🚀 Próximos Passos

1. **Executar Migração**
   ```bash
   php artisan migrate
   ```

2. **Testar APIs com Postman/Insomnia** (veja `AUTENTICACAO_API_DOCS.md`)

3. **Integrar com Frontend** (veja `AUTENTICACAO_FRONTEND_INTEGRATION.md`)

4. **Adicionar Testes Unitários**
   - Testar Value Objects
   - Testar Entidades
   - Testar Serviços de Domínio
   - Testar Repositório

5. **Implementar Middleware de Autenticação**
   - Validar token
   - Executar em rotas protegidas

6. **Expandir Funcionalidades**
   - Refresh token
   - Multi-factor authentication
   - OAuth2 (Google, GitHub, etc.)
   - Session management

---

## 📚 Referências

- **DDD**: Eric Evans - "Domain-Driven Design"
- **SOLID**: Robert C. Martin - "Clean Code"
- **Laravel**: https://laravel.com/docs
- **PHP Security**: https://www.php.net/manual/en/function.password-hash.php

---

## 👨‍💻 Suporte Técnico

Para dúvidas sobre a arquitetura:
1. Consulte este documento
2. Revise os comentários no código
3. Examine os DTOs para estrutura de dados
4. Teste com exemplos em `AUTENTICACAO_FRONTEND_INTEGRATION.md`

