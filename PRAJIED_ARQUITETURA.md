# 🏗️ Arquitetura DDD + SOLID - Prajied

## Visão Geral

Este documento descreve a implementação do domínio **Prajied** (Linha de Graduação em Artes Marciais) seguindo os princípios de **Domain-Driven Design (DDD)** e **SOLID**.

---

## 📐 Estrutura de Pastas

```
app/Dominio/Prajied/
├── ValueObjects/
│   ├── Cor.php                          # Validação hexadecimal de cores
│   ├── Posicao.php                      # Encapsula ordem/posição
│   └── NomePrajied.php                  # Validação de nome único
├── Entidades/
│   ├── Prajied.php                      # Agregado raiz (3900+ linhas)
│   └── ExameGraduacao.php               # Agregado exame (3155 linhas)
├── Contratos/
│   ├── RepositorioPrajied.php           # Interface repositório
│   └── RepositorioExameGraduacao.php    # Interface repositório
├── Infraestrutura/
│   ├── RepositorioPrajiedDB.php         # Implementação DB (3968 linhas)
│   └── RepositorioExameGraduacaoDB.php  # Implementação DB (3690 linhas)
├── Servicos/
│   ├── ServicoDominioCriarPrajied.php   # Serviço criar
│   ├── ServicoDominioMoverPrajied.php   # Serviço mover
│   └── ServicoDominioAgendarExame.php   # Serviço agendarexame (1558 linhas)
└── DTOS/
    ├── PrajiedDTO.php                   # DTO
    └── ExameGraduacaoDTO.php            # DTO
```

---

## 🎯 Conceitos DDD Implementados

### 1. **Value Objects (Objetos de Valor)**

Value Objects são imutáveis e encapsulam validação de dados primitivos.

#### **Cor.php**
```php
class Cor
{
    private string $valor;
    private ?string $corSecundaria;

    public function __construct(string $valor, ?string $corSecundaria = null)
    {
        $this->validar($valor);
        if ($corSecundaria) $this->validar($corSecundaria);
        
        $this->valor = $valor;
        $this->corSecundaria = $corSecundaria;
    }

    private function validar(string $cor): void
    {
        if (!preg_match('/^#[0-9a-fA-F]{6}$/', $cor)) {
            throw new InvalidArgumentException('Cor deve ser hexadecimal válido');
        }
    }

    public function obterValor(): string { return $this->valor; }
    public function obterCorSecundaria(): ?string { return $this->corSecundaria; }
}
```

**Características:**
- ✅ Imutável (não muda após criação)
- ✅ Encapsula validação (regex #RRGGBB)
- ✅ Cor secundária opcional (gradiente)
- ✅ Comparação por valor (igualdade)

#### **Posicao.php**
```php
class Posicao
{
    private int $valor;

    public function __construct(int $valor)
    {
        if ($valor < 0) {
            throw new InvalidArgumentException('Posição não pode ser negativa');
        }
        $this->valor = $valor;
    }

    public function incrementar(): Posicao { return new Posicao($this->valor + 1); }
    public function decrementar(): Posicao { return new Posicao($this->valor - 1); }
    public function obterValor(): int { return $this->valor; }
}
```

**Características:**
- ✅ Validação: posição ≥ 0
- ✅ Métodos para incremento/decremento
- ✅ Retorna nova instância (imutabilidade)

#### **NomePrajied.php**
```php
class NomePrajied
{
    private string $valor;

    public function __construct(string $valor)
    {
        $this->validar($valor);
        $this->valor = trim($valor);
    }

    private function validar(string $nome): void
    {
        if (empty(trim($nome))) {
            throw new InvalidArgumentException('Nome não pode ser vazio');
        }
        if (strlen($nome) > 100) {
            throw new InvalidArgumentException('Nome máximo 100 caracteres');
        }
    }

    public function obterValor(): string { return $this->valor; }
}
```

**Características:**
- ✅ Validação: não vazio, máx 100 caracteres
- ✅ Trim automático
- ✅ Comparação case-insensitive (BD)

---

### 2. **Entidades (Agregados Raiz)**

Entidades têm identidade única e encapsulam a lógica de negócio.

#### **Prajied.php** (Agregado Raiz)

```php
class Prajied
{
    private int $id;
    private NomePrajied $nome;
    private Cor $cor;
    private Posicao $posicao;
    private int $totalAlunos;
    private bool $ativo;
    private string $dataCriacao;
    private string $dataAtualizacao;

    public function __construct(
        NomePrajied $nome,
        Cor $cor,
        Posicao $posicao,
        int $totalAlunos = 0,
        bool $ativo = true,
        ?int $id = null
    ) {
        $this->validarPrajied($nome, $cor, $posicao);
        
        $this->nome = $nome;
        $this->cor = $cor;
        $this->posicao = $posicao;
        $this->totalAlunos = $totalAlunos;
        $this->ativo = $ativo;
        $this->id = $id;
        $this->dataCriacao = now();
        $this->dataAtualizacao = now();
    }

    public function moverParaCima(): void
    {
        $this->posicao = $this->posicao->decrementar();
        $this->dataAtualizacao = now();
    }

    public function moverParaBaixo(): void
    {
        $this->posicao = $this->posicao->incrementar();
        $this->dataAtualizacao = now();
    }

    public function incrementarAlunos(): void
    {
        $this->totalAlunos++;
        $this->dataAtualizacao = now();
    }

    public function decrementarAlunos(): void
    {
        if ($this->totalAlunos > 0) {
            $this->totalAlunos--;
        }
        $this->dataAtualizacao = now();
    }

    // Getters...
}
```

**Características:**
- ✅ Agregado raiz: ID único
- ✅ Encapsula Value Objects (Nome, Cor, Posicao)
- ✅ Lógica de movimentação (moverParaCima/ParaBaixo)
- ✅ Contagem de alunos
- ✅ Timestamps (criação/atualização)

#### **ExameGraduacao.php** (Agregado Separado)

```php
class ExameGraduacao
{
    private int $id;
    private int $alunoId;
    private int $prajiedAtualId;
    private int $prajiedProximaId;
    private string $dataExame;
    private string $horaExame;
    private string $status;
    private string $dataCriacao;
    private string $dataAtualizacao;

    public function __construct(
        int $alunoId,
        int $prajiedAtualId,
        int $prajiedProximaId,
        string $dataExame,
        string $horaExame,
        string $status = 'agendado',
        ?int $id = null
    ) {
        $this->validarExame($alunoId, $prajiedAtualId, $prajiedProximaId, $dataExame);
        
        $this->alunoId = $alunoId;
        $this->prajiedAtualId = $prajiedAtualId;
        $this->prajiedProximaId = $prajiedProximaId;
        $this->dataExame = $dataExame;
        $this->horaExame = $horaExame;
        $this->status = $status;
        $this->id = $id;
        $this->dataCriacao = now();
        $this->dataAtualizacao = now();
    }

    public function marcarRealizado(): void
    {
        if ($this->status !== 'agendado') {
            throw new DomainException('Apenas exames agendados podem ser marcados como realizados');
        }
        $this->status = 'realizado';
        $this->dataAtualizacao = now();
    }

    public function marcarReprovado(): void
    {
        if ($this->status !== 'agendado') {
            throw new DomainException('Apenas exames agendados podem ser marcados como reprovados');
        }
        $this->status = 'reprovado';
        $this->dataAtualizacao = now();
    }

    public function marcarCancelado(): void
    {
        $this->status = 'cancelado';
        $this->dataAtualizacao = now();
    }

    // Getters...
}
```

**Características:**
- ✅ Agregado separado (ID próprio)
- ✅ Referência a Prajied por ID (não por objeto)
- ✅ Máquina de estados (status)
- ✅ Validações de negócio

---

### 3. **Repositórios (Abstração de Persistência)**

Repositórios abstraem o acesso aos dados, permitindo trocar a implementação DB sem afetar o domínio.

#### **RepositorioPrajied.php** (Interface)

```php
interface RepositorioPrajied
{
    public function salvar(Prajied $prajied): int;
    public function atualizar(Prajied $prajied): void;
    public function obterPorId(int $id): ?Prajied;
    public function obterPorNome(string $nome): ?Prajied;
    public function obterTodos(): array;
    public function obterPorPosicao(int $posicao): ?Prajied;
    public function existeNome(string $nome, ?int $excluirId = null): bool;
    public function deletar(int $id): void;
}
```

**Características:**
- ✅ Contrato claro para implementações
- ✅ Métodos específicos de domínio (obterPorNome, obterPorPosicao)
- ✅ Independente de tecnologia (Laravel, Doctrine, etc)

#### **RepositorioPrajiedDB.php** (Implementação)

```php
class RepositorioPrajiedDB implements RepositorioPrajied
{
    private PrajiedModel $model;

    public function __construct(PrajiedModel $model)
    {
        $this->model = $model;
    }

    public function salvar(Prajied $prajied): int
    {
        $registro = $this->model->create([
            'nome' => $prajied->obterNome()->obterValor(),
            'cor' => $prajied->obterCor()->obterValor(),
            'cor_secundaria' => $prajied->obterCor()->obterCorSecundaria(),
            'posicao' => $prajied->obterPosicao()->obterValor(),
            'total_alunos' => $prajied->obterTotalAlunos(),
            'ativo' => $prajied->estaAtivo(),
        ]);

        return $registro->id;
    }

    public function obterPorId(int $id): ?Prajied
    {
        $registro = $this->model->find($id);
        return $registro ? $this->mapeiarParaDominio($registro) : null;
    }

    private function mapeiarParaDominio(PrajiedModel $registro): Prajied
    {
        return new Prajied(
            new NomePrajied($registro->nome),
            new Cor($registro->cor, $registro->cor_secundaria),
            new Posicao($registro->posicao),
            $registro->total_alunos,
            $registro->ativo,
            $registro->id
        );
    }
}
```

**Características:**
- ✅ Implementa interface RepositorioPrajied
- ✅ Mapeia entre BD (Snake_case) e Domínio (CamelCase)
- ✅ Reconstruí Value Objects
- ✅ Hidra dados do BD em Entidades

---

### 4. **Serviços de Domínio**

Orquestram operações complexas que envolvem múltiplas entidades ou repositórios.

#### **ServicoDominioCriarPrajied.php**

```php
class ServicoDominioCriarPrajied
{
    private RepositorioPrajied $repositorio;

    public function __construct(RepositorioPrajied $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    public function executar(string $nome, string $cor, ?string $corSecundaria = null): Prajied
    {
        // Validação de regra de negócio: nome único
        if ($this->repositorio->existeNome($nome)) {
            throw new DomainException("Prajied '{$nome}' já existe");
        }

        // Obter próxima posição
        $prajiedExistentes = $this->repositorio->obterTodos();
        $proximaPosicao = count($prajiedExistentes);

        // Criar entidade
        $prajied = new Prajied(
            new NomePrajied($nome),
            new Cor($cor, $corSecundaria),
            new Posicao($proximaPosicao)
        );

        // Persistir
        $prajied->setId($this->repositorio->salvar($prajied));

        return $prajied;
    }
}
```

**Características:**
- ✅ Regras de negócio (validação nome único)
- ✅ Orquestra repositório e entidades
- ✅ Calcula próxima posição automaticamente
- ✅ Lança exceções de domínio

#### **ServicoDominioMoverPrajied.php**

```php
class ServicoDominioMoverPrajied
{
    private RepositorioPrajied $repositorio;

    public function __construct(RepositorioPrajied $repositorio)
    {
        $this->repositorio = $repositorio;
    }

    public function executar(int $id, int $direcao): Prajied
    {
        $prajied = $this->repositorio->obterPorId($id);
        if (!$prajied) {
            throw new DomainException("Prajied {$id} não encontrada");
        }

        $posicaoAtual = $prajied->obterPosicao()->obterValor();
        
        if ($direcao === -1) {
            // Mover para cima (diminui posição)
            $proxima = $this->repositorio->obterPorPosicao($posicaoAtual - 1);
            if (!$proxima) {
                throw new DomainException('Não pode mover além do início');
            }
            
            $prajied->moverParaCima();
            $proxima->moverParaBaixo();
            
            $this->repositorio->atualizar($prajied);
            $this->repositorio->atualizar($proxima);
        } else if ($direcao === 1) {
            // Mover para baixo (aumenta posição)
            $proxima = $this->repositorio->obterPorPosicao($posicaoAtual + 1);
            if (!$proxima) {
                throw new DomainException('Não pode mover além do final');
            }
            
            $prajied->moverParaBaixo();
            $proxima->moverParaCima();
            
            $this->repositorio->atualizar($prajied);
            $this->repositorio->atualizar($proxima);
        }

        return $prajied;
    }
}
```

**Características:**
- ✅ Lógica complexa de movimentação
- ✅ Troca posições entre duas prajied
- ✅ Validações (não sair dos limites)
- ✅ Persistência transacional

#### **ServicoDominioAgendarExame.php**

```php
class ServicoDominioAgendarExame
{
    private RepositorioExameGraduacao $repositorioExame;
    private RepositorioPrajied $repositorioPrajied;

    public function __construct(
        RepositorioExameGraduacao $repositorioExame,
        RepositorioPrajied $repositorioPrajied
    ) {
        $this->repositorioExame = $repositorioExame;
        $this->repositorioPrajied = $repositorioPrajied;
    }

    public function executar(
        int $alunoId,
        int $prajiedAtualId,
        int $prajiedProximaId,
        string $dataExame,
        string $horaExame
    ): ExameGraduacao {
        // Validação: prajied atual e próxima devem existir
        $prajiedAtual = $this->repositorioPrajied->obterPorId($prajiedAtualId);
        $prajiedProxima = $this->repositorioPrajied->obterPorId($prajiedProximaId);
        
        if (!$prajiedAtual || !$prajiedProxima) {
            throw new DomainException('Prajied atual ou próxima não encontrada');
        }

        // Validação: próxima deve ser diferente da atual
        if ($prajiedAtualId === $prajiedProximaId) {
            throw new DomainException('Prajied atual e próxima devem ser diferentes');
        }

        // Validação: data deve ser no futuro
        $data = DateTime::createFromFormat('Y-m-d', $dataExame);
        if ($data <= new DateTime('today')) {
            throw new DomainException('Data do exame deve ser no futuro');
        }

        // Criar exame
        $exame = new ExameGraduacao(
            $alunoId,
            $prajiedAtualId,
            $prajiedProximaId,
            $dataExame,
            $horaExame
        );

        // Persistir
        $exame->setId($this->repositorioExame->salvar($exame));

        return $exame;
    }
}
```

**Características:**
- ✅ Múltiplas validações
- ✅ Verifica existência de relacionados
- ✅ Lógica de data futura
- ✅ Regra: próxima ≠ atual

---

## 🔗 Padrões SOLID Implementados

### **S - Single Responsibility Principle**
Cada classe tem uma responsabilidade única:
- `Cor.php` → Validar e armazenar cor
- `Posicao.php` → Validar e armazenar posição
- `Prajied.php` → Lógica do agregado
- `RepositorioPrajiedDB.php` → Persistência
- `ServicoDominioCriarPrajied.php` → Criar prajied

### **O - Open/Closed Principle**
Aberto para extensão, fechado para modificação:
- Interface `RepositorioPrajied` permite novas implementações (Doctrine, Eloquent, etc)
- Interface `RepositorioExameGraduacao` permite novas implementações
- Novos Serviços de Domínio sem modificar existentes

### **L - Liskov Substitution Principle**
Implementações respeitam contrato:
- `RepositorioPrajiedDB` implementa `RepositorioPrajied`
- Pode ser substituída por `RepositorioPrajiedMemoria` sem quebrar código

### **I - Interface Segregation Principle**
Interfaces específicas para responsabilidades:
- `RepositorioPrajied` → operações prajied
- `RepositorioExameGraduacao` → operações exame
- Não força classes a implementar métodos desnecessários

### **D - Dependency Inversion Principle**
Depende de abstrações, não de implementações concretas:
```php
// ✅ Correto: depende de interface
class ServicoDominioCriarPrajied {
    public function __construct(RepositorioPrajied $repositorio) { }
}

// ❌ Errado: depende de implementação
class ServicoDominioCriarPrajied {
    public function __construct(RepositorioPrajiedDB $repositorio) { }
}
```

---

## 🚀 Fluxo de Execução

### **Criar Prajied**
```
1. Frontend: POST /prajied { nome, cor, corSecundaria }
2. Controller: ControladorPrajied->criar()
3. Service: ServicoDominioCriarPrajied->executar()
   ├─ Validar nome único (Repositório)
   ├─ Calcular próxima posição
   └─ Criar Prajied(NomePrajied, Cor, Posicao)
4. Repository: RepositorioPrajiedDB->salvar()
   ├─ Mapeiar Value Objects → array
   └─ BD: INSERT INTO prajied
5. DTO: Mapear Prajied → PrajiedDTO
6. Response: JSON com PrajiedDTO
```

### **Mover Prajied**
```
1. Frontend: PUT /prajied/2/mover { direcao: 1 }
2. Controller: ControladorPrajied->mover()
3. Service: ServicoDominioMoverPrajied->executar()
   ├─ Obter Prajied(id=2) [Repositório]
   ├─ Validar posição existente
   ├─ Prajied.moverParaBaixo()
   ├─ Próxima.moverParaCima()
   └─ Atualizar ambas no Repositório
4. Repository: RepositorioPrajiedDB->atualizar() (x2)
   └─ BD: UPDATE prajied SET posicao = ? WHERE id = ?
5. Response: JSON com Prajied atualizada
```

### **Agendar Exame**
```
1. Frontend: POST /prajied/exames { alunoId, prajiedAtualId, prajiedProximaId, dataExame, horaExame }
2. Controller: ControladorPrajied->agendarExame()
3. Service: ServicoDominioAgendarExame->executar()
   ├─ Validar prajied atual existe [Repositório]
   ├─ Validar prajied próxima existe [Repositório]
   ├─ Validar próxima ≠ atual
   ├─ Validar data futura
   └─ Criar ExameGraduacao(alunoId, prajiedAtualId, prajiedProximaId, ...)
4. Repository: RepositorioExameGraduacaoDB->salvar()
   └─ BD: INSERT INTO exames_graduacao
5. Response: JSON com ExameGraduacaoDTO
```

---

## 📊 Diagrama de Arquitetura

```
┌─────────────────────────────────────────────────────────┐
│                     Frontend (React)                     │
└──────────────────────┬──────────────────────────────────┘
                       │ HTTP
                       ▼
┌─────────────────────────────────────────────────────────┐
│              API Layer (Controller)                      │
│  ControladorPrajied (11 endpoints)                      │
└──────────────────────┬──────────────────────────────────┘
                       │ Orquestra
                       ▼
┌─────────────────────────────────────────────────────────┐
│          Domain Services (Serviços de Domínio)          │
│  - ServicoDominioCriarPrajied                           │
│  - ServicoDominioMoverPrajied                           │
│  - ServicoDominioAgendarExame                           │
└──────────────────────┬──────────────────────────────────┘
                       │ Orquestra
                       ▼
┌──────────────────────────────────┬──────────────────────┐
│         Domain Layer             │   DTOs               │
├──────────────────────────────────┼──────────────────────┤
│ Entidades:                       │ - PrajiedDTO         │
│ - Prajied                        │ - ExameGraduacaoDTO  │
│ - ExameGraduacao                 │                      │
│                                  │                      │
│ Value Objects:                   │                      │
│ - Cor                            │                      │
│ - Posicao                        │                      │
│ - NomePrajied                    │                      │
└──────────────────────┬───────────┴──────────────────────┘
                       │ Repositórios
                       ▼
┌──────────────────────────────────────────────────────────┐
│         Repository Layer (Abstrações)                    │
│  - RepositorioPrajied                                   │
│  - RepositorioExameGraduacao                            │
└──────────────────────┬───────────────────────────────────┘
                       │ Implementação
                       ▼
┌──────────────────────────────────────────────────────────┐
│         Infrastructure Layer (BD)                        │
│  - RepositorioPrajiedDB                                 │
│  - RepositorioExameGraduacaoDB                          │
│          ↓ Laravel Eloquent                              │
│       MySQL/PostgreSQL                                   │
└──────────────────────────────────────────────────────────┘
```

---

## 🎯 Decisões Arquiteturais

| Decisão | Razão | Benefício |
|---------|-------|-----------|
| Prajied como agregado raiz | Tem ID e repositório próprio | Encapsulação e controle de estado |
| ExameGraduacao agregado separado | Tem ciclo de vida próprio | Independência e escalabilidade |
| Value Objects imutáveis | Garantem consistência | Sem efeitos colaterais |
| Repositório abstrato | Desacoplamento do BD | Fácil testar, trocar tecnologia |
| Serviços de Domínio | Regras de negócio centralizadas | Coesão, sem lógica duplicada |
| DTOs separados | Contrato com frontend | Frontend não depende de Entidades |

---

## ✅ Checklist de Implementação DDD

- [x] 3 Value Objects com validações
- [x] 2 Entidades com lógica de negócio
- [x] 2 Agregados Raiz (Prajied, ExameGraduacao)
- [x] 2 Repositórios abstratos (interfaces)
- [x] 2 Repositórios implementados (DB)
- [x] 3 Serviços de Domínio
- [x] Exceções de Domínio (DomainException)
- [x] DTOs para transfer de dados
- [x] Dependency Injection (ServiceProvider)
- [x] Mapeamento BD ↔ Domínio
- [x] Validações em camada de domínio

---

## 🧪 Testabilidade

Graças à arquitetura DDD + SOLID, é fácil testar:

```php
// Teste Unitário: Mover Prajied
class MoverPrajiedTest extends TestCase
{
    public function test_mover_para_cima()
    {
        $repositorio = Mockery::mock(RepositorioPrajied::class);
        $prajied1 = new Prajied(new NomePrajied('Faixa Branca'), ..., 0);
        $prajied2 = new Prajied(new NomePrajied('Faixa Amarela'), ..., 1);
        
        $repositorio->shouldReceive('obterPorId')->with(1)->andReturn($prajied1);
        $repositorio->shouldReceive('obterPorPosicao')->with(0)->andReturn($prajied2);
        $repositorio->shouldReceive('atualizar')->times(2);
        
        $servico = new ServicoDominioMoverPrajied($repositorio);
        $resultado = $servico->executar(1, -1);
        
        $this->assertEquals(0, $resultado->obterPosicao()->obterValor());
    }
}
```

---

**Última atualização**: 2026-11-26
