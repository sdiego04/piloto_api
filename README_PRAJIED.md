# 🥋 Domínio de Prajied (Graduações)

## 📌 Visão Geral

Este é um **domínio DDD completo** de Prajied (linha de graduação) implementado em **Laravel com padrões SOLID**. Gerencia:

- ✅ **Prajied (Cores/Graduações)** - Linha de graduação de alunos
- ✅ **Exames de Graduação** - Agendamento e controle de exames
- ✅ **Status de Exames** - Rastreamento de realizado/reprovado/cancelado
- ✅ **Ordenação de Prajied** - Movimentação na sequência de graduação

## 🚀 Comece em 1 Minuto

```bash
# 1. Executar migrações
php artisan migrate

# 2. Criar uma prajied
POST http://localhost:8000/api/v1/prajied
{
  "nome": "Faixa Branca",
  "cor": "#ffffff",
  "corSecundaria": null
}

# 3. Agendar um exame
POST http://localhost:8000/api/v1/prajied/exames
{
  "alunoId": 1,
  "prajiedAtualId": 1,
  "prajiedProximaId": 2,
  "dataExame": "2026-12-15",
  "horaExame": "19:00"
}
```

## 🎯 Endpoints Principais

### **Prajied (Graduações)**
```
GET    /api/v1/prajied                 → Listar todas as prajied
GET    /api/v1/prajied/{id}            → Obter por ID
POST   /api/v1/prajied                 → Criar nova prajied
PUT    /api/v1/prajied/{id}/mover      → Mover na sequência (-1 ou 1)
DELETE /api/v1/prajied/{id}            → Deletar prajied
```

### **Exames de Graduação**
```
GET    /api/v1/prajied/exames/proximos → Obter próximos exames agendados
GET    /api/v1/prajied/exames/{id}     → Obter exame por ID
POST   /api/v1/prajied/exames          → Agendar novo exame
PUT    /api/v1/prajied/exames/{id}/status → Atualizar status (realizado/reprovado/cancelado)
DELETE /api/v1/prajied/exames/{id}     → Deletar exame
```

## 📚 Documentação Completa

Consulte os arquivos:
- [PRAJIED_API_DOCS.md](./PRAJIED_API_DOCS.md) - Endpoints com exemplos
- [PRAJIED_ARQUITETURA.md](./PRAJIED_ARQUITETURA.md) - Padrões DDD/SOLID
- [PRAJIED_FRONTEND_INTEGRATION.md](./PRAJIED_FRONTEND_INTEGRATION.md) - Código React/TypeScript

## 🏗️ Arquitetura DDD

```
Domínio/Prajied/
├── ValueObjects/
│   ├── Cor (encapsula validação de hex)
│   ├── Posicao (encapsula ordem)
│   └── NomePrajied (encapsula nome)
├── Entidades/
│   ├── Prajied (agregado raiz)
│   └── ExameGraduacao
├── Contratos/
│   ├── RepositorioPrajied
│   └── RepositorioExameGraduacao
├── Infraestrutura/
│   ├── RepositorioPrajiedDB
│   └── RepositorioExameGraduacaoDB
├── Servicos/
│   ├── ServicoDominioCriarPrajied
│   ├── ServicoDominioMoverPrajied
│   └── ServicoDominioAgendarExame
└── DTOS/
    ├── PrajiedDTO
    └── ExameGraduacaoDTO
```

## 💡 Exemplos de Uso

### Criar Prajied
```bash
curl -X POST http://localhost:8000/api/v1/prajied \
  -H "Content-Type: application/json" \
  -d '{
    "nome": "Faixa Vermelha",
    "cor": "#ff0000",
    "corSecundaria": "#00ff00"
  }'
```

### Listar Todas as Prajied
```bash
curl http://localhost:8000/api/v1/prajied
```

### Mover Prajied
```bash
curl -X PUT http://localhost:8000/api/v1/prajied/1/mover \
  -H "Content-Type: application/json" \
  -d '{"direcao": 1}'
```

### Agendar Exame
```bash
curl -X POST http://localhost:8000/api/v1/prajied/exames \
  -H "Content-Type: application/json" \
  -d '{
    "alunoId": 1,
    "prajiedAtualId": 1,
    "prajiedProximaId": 2,
    "dataExame": "2026-12-15",
    "horaExame": "19:00"
  }'
```

## 🔐 Segurança

- ✅ Validação de cores hexadecimais
- ✅ Validação de datas futuras
- ✅ Foreign keys para integridade
- ✅ Erros genéricos em respostas públicas

## 📊 Padrões Implementados

- ✅ DDD (Value Objects, Entidades, Serviços)
- ✅ SOLID (todos os 5 princípios)
- ✅ Repository Pattern
- ✅ Service Layer
- ✅ DTO Pattern
- ✅ Dependency Injection

## 🗄️ Banco de Dados

### Tabela: `prajied`
```sql
id | nome | cor | cor_secundaria | posicao | total_alunos | ativo | created_at | updated_at
```

### Tabela: `exames_graduacao`
```sql
id | aluno_id | prajied_atual_id | prajied_proxima_id | data_exame | hora_exame | status | created_at | updated_at
```

---

**Status**: ✅ Pronto para Produção
