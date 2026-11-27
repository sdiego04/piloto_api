# 🚀 Quick Start - Começar Rápido

## 📋 TL;DR (Resumido Demais)

Você tem **3 domínios DDD + SOLID pronto para usar**:

1. **Autenticação** (4 endpoints)
2. **Students** (5 endpoints)
3. **Prajied** (11 endpoints)

---

## ⚡ 5 Minutos para Começar

### 1. Preparar Backend
```bash
# Terminal 1
cd /Users/diegosilva/Desktop/Projetos/naja/piloto-api

# Executar migrações
php artisan migrate

# Iniciar servidor
php artisan serve
# Acesso: http://localhost:8000
```

### 2. Testar Endpoints
```bash
# Terminal 2 - Testar autenticação
curl -X POST http://localhost:8000/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@example.com","password":"password"}'

# Testar alunos
curl http://localhost:8000/api/v1/alunos

# Testar prajied
curl http://localhost:8000/api/v1/prajied
```

### 3. Integrar Frontend
```typescript
// React/TypeScript
import PrajiedService from './services/prajiedService';

const prajied = await PrajiedService.listarPrajied();
console.log(prajied);
```

---

## 📚 Documentação Rápida

| Documento | Para Quem | O Quê |
|-----------|-----------|-------|
| `QUICK_START.md` | Todos | Este arquivo - começar rápido |
| `README_AUTENTICACAO.md` | Devs | Como fazer login |
| `README_STUDENTS.md` | Devs | Como gerenciar alunos |
| `README_PRAJIED.md` | Devs | Como gerenciar graduação |
| `PRAJIED_API_DOCS.md` | API Consumers | Endpoints do Prajied |
| `PRAJIED_ARQUITETURA.md` | Arquitetos | DDD e SOLID |
| `PRAJIED_FRONTEND_INTEGRATION.md` | Devs Frontend | Código TypeScript |
| `ENTREGA_COMPLETA_3_DOMINIOS.md` | Gerentes | Visão geral completa |

---

## 🔐 Como Fazer Login

### 1. Requisitar Token
```bash
curl -X POST http://localhost:8000/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@example.com",
    "password": "password123"
  }'
```

### 2. Resposta
```json
{
  "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...",
  "refresh_token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...",
  "usuario": {
    "id": 1,
    "email": "admin@example.com",
    "nome": "Admin"
  }
}
```

### 3. Usar Token
```bash
curl http://localhost:8000/api/v1/alunos \
  -H "Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9..."
```

---

## 👥 Gerenciar Alunos

### Listar
```bash
GET /api/v1/alunos
# Retorna array de alunos
```

### Criar
```bash
POST /api/v1/alunos
{
  "nome_completo": "João Silva",
  "email": "joao@example.com",
  "cpf": "123.456.789-00",
  "telefone": "(11) 98765-4321"
}
```

### Obter Um
```bash
GET /api/v1/alunos/1
# Retorna aluno com ID 1
```

### Atualizar
```bash
PUT /api/v1/alunos/1
{
  "nome_completo": "João da Silva",
  "telefone": "(11) 99999-9999"
}
```

### Deletar
```bash
DELETE /api/v1/alunos/1
```

---

## 🥋 Gerenciar Graduação (Prajied)

### Listar Prajied
```bash
GET /api/v1/prajied
# [
#   { id: 1, nome: "Faixa Branca", cor: "#ffffff", posicao: 0, ... },
#   { id: 2, nome: "Faixa Amarela", cor: "#ffff00", posicao: 1, ... }
# ]
```

### Criar Prajied
```bash
POST /api/v1/prajied
{
  "nome": "Faixa Vermelha",
  "cor": "#ff0000",
  "corSecundaria": "#ffff00"
}
```

### Mover Prajied
```bash
PUT /api/v1/prajied/2/mover
{
  "direcao": -1    # -1 = para cima, 1 = para baixo
}
```

### Agendar Exame
```bash
POST /api/v1/prajied/exames
{
  "alunoId": 1,
  "prajiedAtualId": 1,
  "prajiedProximaId": 2,
  "dataExame": "2026-12-15",
  "horaExame": "19:00"
}
```

### Ver Próximos Exames
```bash
GET /api/v1/prajied/exames/proximos
# Retorna exames agendados (status = 'agendado')
```

### Marcar Exame como Realizado
```bash
PUT /api/v1/prajied/exames/1/status
{
  "status": "realizado"    # realizado, reprovado, cancelado
}
```

---

## 💻 Frontend (React/TypeScript)

### 1. Importar Service
```typescript
import PrajiedService from '../services/prajiedService';
```

### 2. Usar Service
```typescript
// Listar
const prajied = await PrajiedService.listarPrajied();

// Criar
const nova = await PrajiedService.criarPrajied('Faixa Preta', '#000000');

// Mover
await PrajiedService.moverPrajied(1, -1);

// Agendar exame
const exame = await PrajiedService.agendarExame(
  alunoId,
  prajiedAtualId,
  prajiedProximaId,
  '2026-12-15',
  '19:00'
);

// Atualizar status
await PrajiedService.atualizarStatusExame(1, 'realizado');
```

### 3. Usar Hook
```typescript
import { usePrajied } from '../hooks/usePrajied';

export const MyComponent = () => {
  const { prajied, criar, mover, deletar } = usePrajied();

  return (
    <div>
      {prajied.map(p => (
        <div key={p.id}>
          <h3>{p.nome}</h3>
          <button onClick={() => mover(p.id, -1)}>Mover ↑</button>
          <button onClick={() => mover(p.id, 1)}>Mover ↓</button>
          <button onClick={() => deletar(p.id)}>Deletar</button>
        </div>
      ))}
    </div>
  );
};
```

---

## 🔧 Troubleshooting

### Problema: "SQLSTATE[42000]"
**Solução**: Executar migrações
```bash
php artisan migrate
```

### Problema: "Class not found"
**Solução**: Autoload dos providers
```bash
php artisan optimize
composer dump-autoload
```

### Problema: "Unauthenticated"
**Solução**: Enviar token no header
```bash
curl ... -H "Authorization: Bearer {seu_token}"
```

### Problema: "Cors error"
**Solução**: Verificar `config/cors.php`
```php
'allowed_origins' => ['http://localhost:3000'], // Seu frontend
```

---

## 📊 Arquivos Importantes

```
Backend:
├── app/Dominio/Autenticacao/     ← Autenticação
├── app/Dominio/Students/         ← Alunos
├── app/Dominio/Prajied/          ← Graduação
├── routes/api.php                ← Endpoints
└── bootstrap/providers.php        ← Registros

Frontend:
├── src/services/prajiedService.ts    ← Service Prajied
├── src/hooks/usePrajied.ts           ← Hook
├── src/components/Prajied.tsx        ← Componente
└── .env                              ← Config API_URL
```

---

## ✅ Checklist Rápido

- [ ] `php artisan migrate` executado
- [ ] `php artisan serve` rodando
- [ ] `GET /api/v1/prajied` retorna array
- [ ] `POST /api/v1/auth/login` retorna token
- [ ] Frontend consegue chamar `/prajied`
- [ ] Service TypeScript importado
- [ ] Componentes usando hook `usePrajied()`

---

## 🎯 Próximos Passos

1. **Testar** - Use Postman/Insomnia para testar endpoints
2. **Integrar** - Copie o code do PRAJIED_FRONTEND_INTEGRATION.md
3. **Customizar** - Adapte para suas necessidades
4. **Deploy** - Publique em produção

---

## 📞 Precisa de Ajuda?

| Dúvida | Consulte |
|--------|----------|
| "Como funciona DDD?" | `PRAJIED_ARQUITETURA.md` |
| "Qual endpoint para X?" | `PRAJIED_API_DOCS.md` |
| "Como integrar React?" | `PRAJIED_FRONTEND_INTEGRATION.md` |
| "Qual é o status da entrega?" | `CHECKLIST_PRAJIED.md` |

---

**Pronto para começar? 🚀 Boa sorte!**
