# Documentação API de Autenticação

## Visão Geral
A API de Autenticação fornece endpoints para gerenciar autenticações de usuários, incluindo registro, login, alteração de senha e gerenciamento de tokens.

## Base URL
```
http://localhost:8000/api/v1
```

## Autenticação
Algumas rotas requerem autenticação via token Bearer.

---

## Endpoints

### 1. **Registrar Novo Usuário com Autenticação**
Cria uma nova autenticação para um usuário existente.

**Endpoint:**
```
POST /autenticacao/registrar
```

**Body:**
```json
{
  "usuarioId": 1,
  "senha": "senha123"
}
```

**Resposta (201):**
```json
{
  "mensagem": "Autenticação criada com sucesso",
  "dados": {
    "id": 1,
    "usuarioId": 1,
    "ativo": true
  }
}
```

**Erros:**
- `409` - Usuário já possui autenticação
- `422` - Validação falhou
- `500` - Erro interno do servidor

---

### 2. **Realizar Login**
Autentica um usuário e gera um token.

**Endpoint:**
```
POST /autenticacao/login
```

**Body:**
```json
{
  "usuarioId": 1,
  "senha": "senha123"
}
```

**Resposta (200):**
```json
{
  "mensagem": "Login realizado com sucesso",
  "dados": {
    "token": "abc123def456...",
    "dataExpiracao": "2024-01-15 10:30:00"
  }
}
```

**Erros:**
- `401` - Credenciais inválidas ou autenticação inativa
- `422` - Validação falhou
- `500` - Erro interno do servidor

---

### 3. **Obter Autenticação por ID**
Recupera os detalhes de uma autenticação específica.

**Endpoint:**
```
GET /autenticacao/{id}
```

**Parâmetros:**
- `id` (path, required) - ID da autenticação

**Resposta (200):**
```json
{
  "dados": {
    "id": 1,
    "usuarioId": 1,
    "token": "abc123def456...",
    "dataExpiracao": "2024-01-15 10:30:00",
    "dataCriacao": "2024-01-14 10:30:00",
    "dataAtualizacao": "2024-01-14 10:30:00",
    "ativo": true
  }
}
```

**Erros:**
- `404` - Autenticação não encontrada
- `500` - Erro interno do servidor

---

### 4. **Obter Autenticação por Usuário**
Recupera a autenticação de um usuário específico.

**Endpoint:**
```
GET /autenticacao/usuario/{usuarioId}
```

**Parâmetros:**
- `usuarioId` (path, required) - ID do usuário

**Resposta (200):**
```json
{
  "dados": {
    "id": 1,
    "usuarioId": 1,
    "token": "abc123def456...",
    "dataExpiracao": "2024-01-15 10:30:00",
    "dataCriacao": "2024-01-14 10:30:00",
    "dataAtualizacao": "2024-01-14 10:30:00",
    "ativo": true
  }
}
```

**Erros:**
- `404` - Autenticação não encontrada
- `500` - Erro interno do servidor

---

### 5. **Alterar Senha**
Altera a senha de um usuário autenticado.

**Endpoint:**
```
PUT /autenticacao/{id}/senha
```

**Parâmetros:**
- `id` (path, required) - ID da autenticação

**Body:**
```json
{
  "senhaAtual": "senha123",
  "novaSenha": "novaSenha456"
}
```

**Resposta (200):**
```json
{
  "mensagem": "Senha alterada com sucesso"
}
```

**Erros:**
- `400` - Erro de validação de domínio
- `401` - Senha atual incorreta
- `404` - Autenticação não encontrada
- `422` - Validação falhou
- `500` - Erro interno do servidor

---

### 6. **Desativar Autenticação**
Desativa a autenticação de um usuário.

**Endpoint:**
```
PUT /autenticacao/{id}/desativar
```

**Parâmetros:**
- `id` (path, required) - ID da autenticação

**Resposta (200):**
```json
{
  "mensagem": "Autenticação desativada com sucesso"
}
```

**Erros:**
- `404` - Autenticação não encontrada
- `500` - Erro interno do servidor

---

### 7. **Ativar Autenticação**
Ativa a autenticação de um usuário.

**Endpoint:**
```
PUT /autenticacao/{id}/ativar
```

**Parâmetros:**
- `id` (path, required) - ID da autenticação

**Resposta (200):**
```json
{
  "mensagem": "Autenticação ativada com sucesso"
}
```

**Erros:**
- `404` - Autenticação não encontrada
- `500` - Erro interno do servidor

---

### 8. **Listar Todas as Autenticações (Paginado)**
Lista todas as autenticações com paginação.

**Endpoint:**
```
GET /autenticacao?pagina=1&limite=10
```

**Parâmetros de Query:**
- `pagina` (optional) - Número da página (padrão: 1)
- `limite` (optional) - Itens por página (padrão: 10)

**Resposta (200):**
```json
{
  "dados": [
    {
      "id": 1,
      "usuarioId": 1,
      "token": "abc123def456...",
      "dataExpiracao": "2024-01-15 10:30:00",
      "dataCriacao": "2024-01-14 10:30:00",
      "dataAtualizacao": "2024-01-14 10:30:00",
      "ativo": true
    }
  ],
  "paginacao": {
    "pagina": 1,
    "limite": 10,
    "total": 1,
    "totalPaginas": 1
  }
}
```

**Erros:**
- `500` - Erro interno do servidor

---

### 9. **Deletar Autenticação**
Remove uma autenticação do sistema.

**Endpoint:**
```
DELETE /autenticacao/{id}
```

**Parâmetros:**
- `id` (path, required) - ID da autenticação

**Resposta (200):**
```json
{
  "mensagem": "Autenticação deletada com sucesso"
}
```

**Erros:**
- `404` - Autenticação não encontrada
- `500` - Erro interno do servidor

---

## Exemplo de Uso (JavaScript/Fetch)

### Login
```javascript
async function login(usuarioId, senha) {
  const response = await fetch('http://localhost:8000/api/v1/autenticacao/login', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
    },
    body: JSON.stringify({
      usuarioId,
      senha
    })
  });

  const data = await response.json();
  
  if (response.ok) {
    localStorage.setItem('token', data.dados.token);
    localStorage.setItem('tokenExpiracao', data.dados.dataExpiracao);
    return data.dados;
  } else {
    throw new Error(data.erro);
  }
}
```

### Registrar Nova Autenticação
```javascript
async function registrar(usuarioId, senha) {
  const response = await fetch('http://localhost:8000/api/v1/autenticacao/registrar', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
    },
    body: JSON.stringify({
      usuarioId,
      senha
    })
  });

  const data = await response.json();
  
  if (response.ok) {
    return data.dados;
  } else {
    throw new Error(data.erro);
  }
}
```

### Alterar Senha
```javascript
async function alterarSenha(autenticacaoId, senhaAtual, novaSenha) {
  const response = await fetch(
    `http://localhost:8000/api/v1/autenticacao/${autenticacaoId}/senha`,
    {
      method: 'PUT',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({
        senhaAtual,
        novaSenha
      })
    }
  );

  const data = await response.json();
  
  if (!response.ok) {
    throw new Error(data.erro);
  }
  
  return data;
}
```

---

## Códigos de Status HTTP

| Código | Significado |
|--------|-------------|
| 200 | Sucesso |
| 201 | Criado com sucesso |
| 400 | Erro de validação de domínio |
| 401 | Não autorizado / Credenciais inválidas |
| 404 | Recurso não encontrado |
| 409 | Conflito (ex: usuário já existe) |
| 422 | Validação falhou |
| 500 | Erro interno do servidor |

---

## Estrutura de Domínio DDD

### Value Objects
- **Senha**: Encapsula a lógica de hash seguro (BCRYPT)
- **Token**: Encapsula geração e validação de tokens

### Entidades
- **Autenticacao**: Entidade principal do domínio

### Serviços de Domínio
- **ServicoDominioCriarAutenticacao**: Cria nova autenticação
- **ServicoDominioLoginAutenticacao**: Realiza login e gera token

### Repositórios
- **RepositorioAutenticacao**: Interface para persistência
- **RepositorioAutenticacaoDB**: Implementação com Laravel DB

---

## Padrões SOLID Aplicados

✅ **Single Responsibility**: Cada classe tem uma única responsabilidade
✅ **Open/Closed**: Aberto para extensão via interfaces
✅ **Liskov Substitution**: Repositório segue contrato
✅ **Interface Segregation**: Interfaces específicas
✅ **Dependency Inversion**: Injeta dependências via construtor

---

## Pré-requisitos

- Laravel 11+
- PHP 8.1+
- Banco de dados (MySQL, PostgreSQL, etc.)

## Instalação

1. Execute a migração:
```bash
php artisan migrate
```

2. Registre o Provider em `bootstrap/providers.php` (já feito)

3. Pronto! As APIs estão disponíveis.

---

## Notas Importantes

- Senhas são armazenadas com hash BCRYPT
- Tokens expiram em 24 horas
- Um usuário pode ter apenas uma autenticação
- Desativar uma autenticação remove o token associado
