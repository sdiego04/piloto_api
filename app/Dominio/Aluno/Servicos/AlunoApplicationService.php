<?php

namespace App\Dominio\Aluno\Servicos;

use App\Dominio\Aluno\DTOs\CadastrarAlunoInput;
use App\Dominio\Aluno\DTOs\AtualizarAlunoInput;
use App\Dominio\Aluno\DTOs\AlunoOutput;
use App\Dominio\Aluno\Entidades\Aluno;
use App\Dominio\Aluno\Entidades\Plano;
use App\Dominio\Aluno\Entidades\Faixa;
use App\Dominio\Aluno\Entidades\Nivel;
use App\Dominio\Aluno\Infraestrutura\AlunoMapper;
use App\Dominio\ObjetoDeValor\Cpf;
use App\Dominio\ObjetoDeValor\Uid;
use App\Dominio\ObjetoDeValor\Email;
use App\Dominio\ObjetoDeValor\Telefone;

class AlunoApplicationService
{
    public function __construct(
        private AlunoDomainService $alunoDomainService,
    ) {}

    public function cadastrarAluno(CadastrarAlunoInput $dados): AlunoOutput
    {
        // 1. Criar Value Objects (validam regras internas)
        $cpf = new Cpf($dados->cpf);
        $email = new Email($dados->email);
        $telefone = new Telefone($dados->telefone);
        $telefoneEmergencia = new Telefone($dados->telefoneEmergencia);
        $plano = Plano::criar($dados->plano);
        $faixa = Faixa::criar($dados->faixa);
        
        // Inferir nível baseado na faixa
        $nivel = $this->inferirNivel($dados->faixa);

        // 2. Criar a Entidade Raiz do Agregado
        $aluno = Aluno::registrar(
            uid: (string) Uid::gerar(),
            nomeCompleto: $dados->nomeCompleto,
            cpf: $cpf,
            dataNascimento: $dados->dataNascimento,
            email: $email,
            telefone: $telefone,
            cep: $dados->cep,
            rua: $dados->rua,
            numero: $dados->numero,
            cidade: $dados->cidade,
            nomeEmergencia: $dados->nomeEmergencia,
            telefoneEmergencia: $telefoneEmergencia,
            plano: $plano,
            nomeTurma: $dados->nomeTurma,
            faixa: $faixa,
            nivel: $nivel,
            dataInicio: $dados->dataInicio,
            diaVencimento: $dados->diaVencimento,
            notasLesao: $dados->notasLesao,
            certificadoMedico: $dados->certificadoMedico
        );

        // 3. Passar para o Serviço de Domínio aplicar regras de negócio
        $this->alunoDomainService->registrarAluno($aluno);

        return AlunoMapper::toOutput($aluno);
    }

    public function atualizarAluno(string $id, AtualizarAlunoInput $dados): AlunoOutput
    {
        $aluno = $this->resolver($id);

        $email = new Email($dados->email);
        $telefone = new Telefone($dados->telefone);
        $telefoneEmergencia = new Telefone($dados->telefoneEmergencia);
        $plano = Plano::criar($dados->plano);
        $faixa = Faixa::criar($dados->faixa);
        $nivel = $this->inferirNivel($dados->faixa);

        $aluno->atualizar(
            nomeCompleto: $dados->nomeCompleto,
            dataNascimento: $dados->dataNascimento,
            email: $email,
            telefone: $telefone,
            cep: $dados->cep,
            rua: $dados->rua,
            numero: $dados->numero,
            cidade: $dados->cidade,
            nomeEmergencia: $dados->nomeEmergencia,
            telefoneEmergencia: $telefoneEmergencia,
            plano: $plano,
            nomeTurma: $dados->nomeTurma,
            faixa: $faixa,
            nivel: $nivel,
            diaVencimento: $dados->diaVencimento,
            notasLesao: $dados->notasLesao,
            certificadoMedico: $dados->certificadoMedico
        );

        $this->alunoDomainService->atualizarAluno($aluno);

        return AlunoMapper::toOutput($aluno);
    }

    public function buscarAlunoPorId(string $id): ?AlunoOutput
    {
        $aluno = $this->alunoDomainService->resolver($id);
        if (!$aluno) {
            return null;
        }
        return AlunoMapper::toOutput($aluno);
    }

    public function listarAlunos(int $page = 1, int $pageSize = 10, ?string $filtro = null): array
    {
        $alunos = $this->alunoDomainService->listarAlunos($page, $pageSize, $filtro);
        $total = $this->alunoDomainService->contarAlunos($filtro);

        return [
            'items' => array_map(fn(Aluno $aluno) => AlunoMapper::toOutput($aluno), $alunos),
            'total' => $total,
            'page' => $page,
            'pageSize' => $pageSize,
        ];
    }

    public function deletarAluno(string $id): void
    {
        $aluno = $this->resolver($id);
        $this->alunoDomainService->deletarAluno((int) $aluno->getId());
    }

    public function registrarTreinamento(string $id, string $data): AlunoOutput
    {
        $aluno = $this->resolver($id);

        $aluno->registrarTreinamento($data);
        $this->alunoDomainService->atualizarAluno($aluno);

        return AlunoMapper::toOutput($aluno);
    }

    private function inferirNivel(string $faixa): Nivel
    {
        return match ($faixa) {
            'white', 'yellow', 'orange' => Nivel::criar('beginner'),
            'green', 'blue' => Nivel::criar('intermediate'),
            'purple', 'brown', 'black' => Nivel::criar('advanced'),
            default => Nivel::criar('beginner'),
        };
    }

    private function resolver(string $id): Aluno
    {
        $aluno = $this->alunoDomainService->resolver($id);
        if (!$aluno || $aluno->getId() === null) {
            throw new \DomainException("Aluno com ID {$id} não encontrado.");
        }

        return $aluno;
    }
}
