# 📖 Documentação de APIs - Prajied

## Base URL
```
http://localhost:8000/api/v1
```

---

## 🥋 Endpoints de Prajied

### 1. **Listar Todas as Prajied**
Retorna todas as prajied (cores/graduações) ordenadas por posição.

**Endpoint:**
```
GET /prajied
```

**Resposta (200):**
```json
{
  "dados": [
    {
      "id": 1,
      "nome": "Faixa Branca",
      "cor": "#ffffff",
      "corSecundaria": null,
      "posicao": 0,
      "totalAlunos": 5,
      "dataCriacao": "2026-11-26 10:00:00",
      "dataAtualizacao": "2026-11-26 10:00:00",
      "ativo": true
    }
  ]
}
```

---

### 2. **Obter Prajied por ID**
Recupera os detalhes de uma prajied específica.

**Endpoint:**
```
GET /prajied/{id}
```

**Parâmetros:**
- `id` (path, required) - ID da prajied

**Resposta (200):**
```json
{
  "dados": {
    "id": 1,
    "nome": "Faixa Branca",
    "cor": "#ffffff",
    "corSecundaria": null,
    "posicao": 0,
    "totalAlunos": 5,
    "dataCriacao": "2026-11-26 10:00:00",
    "dataAtualizacao": "2026-11-26 10:00:00",
    "ativo": true
  }
}
```

**Erros:**
- `404` - Prajied não encontrada

---

### 3. **Criar Nova Prajied**
Adiciona uma nova prajied à linha de graduação.

**Endpoint:**
```
POST /prajied
```

**Body:**
```json
{
  "nome": "Faixa Vermelha",
  "cor": "#ff0000",
  "corSecundaria": "#ffff00"
}
```

**Resposta (201):**
```json
{
  "mensagem": "Prajied criada com sucesso",
  "dados": {
    "id": 2,
    "nome": "Faixa Vermelha",
    "cor": "#ff0000",
    "corSecundaria": "#ffff00",
    "posicao": 1,
    "totalAlunos": 0,
    "dataCriacao": "2026-11-26 10:30:00",
    "dataAtualizacao": "2026-11-26 10:30:00",
    "ativo": true
  }
}
```

**Erros:**
- `409` - Prajied com esse nome já existe
- `422` - Validação falhou

---

### 4. **Mover Prajied na Sequência**
Move uma prajied para cima (-1) ou para baixo (1) na sequência.

**Endpoint:**
```
PUT /prajied/{id}/mover
```

**Parâmetros:**
- `id` (path, required) - ID da prajied

**Body:**
```json
{
  "direcao": 1
}
```

**Direcao:**
- `-1` - Mover para cima (diminui posição)
- `1` - Mover para baixo (aumenta posição)

**Resposta (200):**
```json
{
  "mensagem": "Prajied movida com sucesso",
  "dados": {
    "id": 2,
    "nome": "Faixa Vermelha",
    "cor": "#ff0000",
    "corSecundaria": "#ffff00",
    "posicao": 2,
    "totalAlunos": 0,
    "dataCriacao": "2026-11-26 10:30:00",
    "dataAtualizacao": "2026-11-26 10:35:00",
    "ativo": true
  }
}
```

**Erros:**
- `400` - Erro de validação de domínio
- `404` - Prajied não encontrada

---

### 5. **Deletar Prajied**
Remove uma prajied do sistema.

**Endpoint:**
```
DELETE /prajied/{id}
```

**Parâmetros:**
- `id` (path, required) - ID da prajied

**Resposta (200):**
```json
{
  "mensagem": "Prajied deletada com sucesso"
}
```

**Erros:**
- `404` - Prajied não encontrada

---

## 📅 Endpoints de Exames de Graduação

### 6. **Obter Próximos Exames Agendados**
Retorna todos os exames agendados para o futuro.

**Endpoint:**
```
GET /prajied/exames/proximos
```

**Resposta (200):**
```json
{
  "dados": [
    {
      "id": 1,
      "alunoId": 1,
      "prajiedAtualId": 1,
      "prajiedProximaId": 2,
      "dataExame": "2026-12-15",
      "horaExame": "19:00",
      "status": "agendado",
      "dataCriacao": "2026-11-26 10:00:00",
      "dataAtualizacao": "2026-11-26 10:00:00"
    }
  ],
  "total": 1
}
```

---

### 7. **Obter Exame por ID**
Recupera os detalhes de um exame específico.

**Endpoint:**
```
GET /prajied/exames/{id}
```

**Parâmetros:**
- `id` (path, required) - ID do exame

**Resposta (200):**
```json
{
  "dados": {
    "id": 1,
    "alunoId": 1,
    "prajiedAtualId": 1,
    "prajiedProximaId": 2,
    "dataExame": "2026-12-15",
    "horaExame": "19:00",
    "status": "agendado",
    "dataCriacao": "2026-11-26 10:00:00",
    "dataAtualizacao": "2026-11-26 10:00:00"
  }
}
```

**Erros:**
- `404` - Exame não encontrado

---

### 8. **Agendar Novo Exame de Graduação**
Cria um novo agendamento de exame.

**Endpoint:**
```
POST /prajied/exames
```

**Body:**
```json
{
  "alunoId": 1,
  "prajiedAtualId": 1,
  "prajiedProximaId": 2,
  "dataExame": "2026-12-15",
  "horaExame": "19:00"
}
```

**Resposta (201):**
```json
{
  "mensagem": "Exame agendado com sucesso",
  "dados": {
    "id": 1,
    "alunoId": 1,
    "prajiedAtualId": 1,
    "prajiedProximaId": 2,
    "dataExame": "2026-12-15",
    "horaExame": "19:00",
    "status": "agendado",
    "dataCriacao": "2026-11-26 10:00:00",
    "dataAtualizacao": "2026-11-26 10:00:00"
  }
}
```

**Erros:**
- `409` - Validação de domínio falhou
- `422` - Validação de entrada falhou
- `500` - Erro interno do servidor

---

### 9. **Atualizar Status do Exame**
Altera o status de um exame (realizado, reprovado, cancelado).

**Endpoint:**
```
PUT /prajied/exames/{id}/status
```

**Parâmetros:**
- `id` (path, required) - ID do exame

**Body:**
```json
{
  "status": "realizado"
}
```

**Status Válidos:**
- `realizado` - Exame foi realizado com sucesso
- `reprovado` - Aluno reprovou no exame
- `cancelado` - Exame foi cancelado

**Resposta (200):**
```json
{
  "mensagem": "Status do exame atualizado com sucesso",
  "dados": {
    "id": 1,
    "alunoId": 1,
    "prajiedAtualId": 1,
    "prajiedProximaId": 2,
    "dataExame": "2026-12-15",
    "horaExame": "19:00",
    "status": "realizado",
    "dataCriacao": "2026-11-26 10:00:00",
    "dataAtualizacao": "2026-11-26 10:30:00"
  }
}
```

**Erros:**
- `404` - Exame não encontrado

---

### 10. **Deletar Exame**
Remove um agendamento de exame.

**Endpoint:**
```
DELETE /prajied/exames/{id}
```

**Parâmetros:**
- `id` (path, required) - ID do exame

**Resposta (200):**
```json
{
  "mensagem": "Exame deletado com sucesso"
}
```

**Erros:**
- `404` - Exame não encontrado

---

## 📋 Exemplo de Fluxo Completo

### 1. Criar Prajied (Faixa Branca)
```bash
POST /prajied
{
  "nome": "Faixa Branca",
  "cor": "#ffffff"
}
# Retorna ID: 1
```

### 2. Criar Prajied (Faixa Amarela)
```bash
POST /prajied
{
  "nome": "Faixa Amarela",
  "cor": "#ffff00"
}
# Retorna ID: 2
```

### 3. Listar Prajied
```bash
GET /prajied
# Retorna ambas as faixas
```

### 4. Agendar Exame
```bash
POST /prajied/exames
{
  "alunoId": 1,
  "prajiedAtualId": 1,
  "prajiedProximaId": 2,
  "dataExame": "2026-12-15",
  "horaExame": "19:00"
}
# Retorna ID: 1
```

### 5. Ver Próximos Exames
```bash
GET /prajied/exames/proximos
# Retorna o exame agendado
```

### 6. Marcar Exame como Realizado
```bash
PUT /prajied/exames/1/status
{
  "status": "realizado"
}
```

---

## 🔐 Códigos de Status

| Código | Significado |
|--------|-------------|
| 200 | Sucesso |
| 201 | Criado com sucesso |
| 400 | Erro de validação de domínio |
| 404 | Recurso não encontrado |
| 409 | Conflito (ex: nome duplicado) |
| 422 | Validação de entrada falhou |
| 500 | Erro interno do servidor |

---

## 💻 Exemplo de Integração Frontend

```typescript
// Obter todas as prajied
const response = await fetch('http://localhost:8000/api/v1/prajied');
const { dados } = await response.json();
console.log(dados); // Array de prajied

// Criar nova prajied
const response = await fetch('http://localhost:8000/api/v1/prajied', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({
    nome: 'Faixa Marrom',
    cor: '#8b4513'
  })
});
const { dados } = await response.json();

// Agendar exame
const response = await fetch('http://localhost:8000/api/v1/prajied/exames', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({
    alunoId: 1,
    prajiedAtualId: 1,
    prajiedProximaId: 2,
    dataExame: '2026-12-15',
    horaExame: '19:00'
  })
});
const { dados } = await response.json();
```

---

**Última atualização**: 2026-11-26
