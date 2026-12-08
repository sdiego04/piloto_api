<?php

declare(strict_types=1);

namespace App\Dominio\Aluno\Servicos;

use App\Dominio\Aluno\Contratos\AlunoRepositorio;
use App\Dominio\Aluno\Contratos\TransacaoAluno;
use App\Dominio\Aluno\DTOS\AlunoInput;
use App\Dominio\Aluno\Entidades\Aluno;
use App\Dominio\Aluno\Exceptions\AlunoDuplicado;
use App\Dominio\Aluno\Exceptions\CadastroInvalido;
use App\Dominio\Aluno\Exceptions\FaixaAlteradaForaDaGraduacao;
use App\Dominio\Contrato\Application\ContratosAluno;
use DateTimeImmutable;
use LogicException;

final readonly class AlunoApplicationService
{
    public function __construct(
        private AlunoRepositorio $alunos,
        private ContratosAluno $contratos,
        private TransacaoAluno $transacao,
    ) {}

    public function cadastrar(int $academiaId, AlunoInput $input): Aluno
    {
        return $this->transacao->executar(function () use ($academiaId, $input): Aluno {
            $this->validarUnicidade($academiaId, $input, null);
            $this->validarResponsavelEContrato($input, false, null);
            $aluno = $this->alunos->salvar($this->montar($academiaId, $input));
            if ($input->modeloContratoId !== null) {
                $this->contratos->vincular($academiaId, $aluno->id ?? throw new LogicException('Aluno salvo sem identificador.'), $input->modeloContratoId, $aluno->responsavel?->dados());
            }

            return $aluno;
        });
    }

    public function atualizar(int $academiaId, string $id, AlunoInput $input): ?Aluno
    {
        $anterior = $this->alunos->buscar($academiaId, $id);
        if ($anterior === null) {
            return null;
        }

        if ($input->faixa !== $anterior->faixa) {
            throw new FaixaAlteradaForaDaGraduacao;
        }

        return $this->transacao->executar(function () use ($academiaId, $id, $input, $anterior): Aluno {
            $contrato = $this->contratos->buscar($academiaId, $id);
            $this->validarResponsavelEContrato($input, $anterior->responsavel !== null, $contrato);
            $this->validarUnicidade($academiaId, $input, $id);
            $aluno = $this->alunos->salvar($this->montar($academiaId, $input, $anterior));
            if ($input->modeloContratoId !== null) {
                $this->contratos->vincular($academiaId, $id, $input->modeloContratoId, $aluno->responsavel?->dados());
            }

            return $aluno;
        });
    }

    public function buscar(int $academiaId, string $id): ?Aluno
    {
        return $this->alunos->buscar($academiaId, $id);
    }

    /** @return array{items: list<Aluno>, total: int} */
    public function listar(int $academiaId, int $pagina, int $porPagina): array
    {
        return $this->alunos->listar($academiaId, $pagina, $porPagina);
    }

    public function excluir(int $academiaId, string $id): bool
    {
        return $this->alunos->excluir($academiaId, $id);
    }

    private function validarUnicidade(int $academiaId, AlunoInput $input, ?string $ignorarId): void
    {
        $erros = $this->alunos->duplicidades($academiaId, $input->cpf, $input->email, $ignorarId);
        if ($erros !== []) {
            throw new AlunoDuplicado($erros);
        }

    }

    /** @param array{id: string, modeloNome: string, conteudo: string, responsavel: ?array<string, string>}|null $contrato */
    private function validarResponsavelEContrato(AlunoInput $input, bool $possuiResponsavel, ?array $contrato): void
    {
        $nascimento = DateTimeImmutable::createFromFormat('!Y-m-d', $input->dataNascimento);
        $hoje = new DateTimeImmutable('today');
        if ($nascimento === false || $nascimento->format('Y-m-d') !== $input->dataNascimento || $nascimento > $hoje) {
            throw new CadastroInvalido('Informe uma data de nascimento válida.');
        }
        if ($contrato !== null && $input->modeloContratoId !== null) {
            throw new CadastroInvalido('O contrato já vinculado não pode ser substituído.');
        }
        if ($nascimento->diff($hoje)->y < 18) {
            if ($input->responsavel === null && ! $possuiResponsavel) {
                throw new CadastroInvalido('Informe os dados do responsável legal para o aluno menor de idade.');
            }
            if ($input->modeloContratoId === null && $contrato === null) {
                throw new CadastroInvalido('Selecione um contrato para o aluno menor de idade.');
            }
            if ($contrato !== null && $contrato['responsavel'] === null) {
                throw new CadastroInvalido('O contrato existente não possui responsável e não pode ser vinculado ao aluno menor de idade.');
            }
        }
    }

    private function montar(int $academiaId, AlunoInput $input, ?Aluno $anterior = null): Aluno
    {
        return new Aluno(
            id: $anterior?->id,
            academiaId: $academiaId,
            nomeCompleto: $input->nomeCompleto,
            cpf: $input->cpf,
            dataNascimento: $input->dataNascimento,
            email: $input->email,
            telefone: $input->telefone,
            endereco: $input->endereco,
            nomeEmergencia: $input->nomeEmergencia,
            telefoneEmergencia: $input->telefoneEmergencia,
            plano: $input->plano,
            nomeTurma: $input->nomeTurma,
            faixa: $input->faixa,
            dataInicio: $input->dataInicio,
            diaVencimento: $input->diaVencimento,
            notasLesao: $input->notasLesao,
            certificadoMedico: $input->certificadoMedico,
            status: $anterior?->status ?? 'active',
            dataUltimoTreinamento: $anterior?->dataUltimoTreinamento,
            responsavel: $input->responsavel ?? $anterior?->responsavel,
        );
    }
}
