<?php

declare(strict_types=1);

namespace App\Dominio\Aluno\Servicos;

use App\Dominio\Aluno\Contratos\AlunoRepositorio;
use App\Dominio\Aluno\DTOS\AlunoInput;
use App\Dominio\Aluno\Entidades\Aluno;
use App\Dominio\Aluno\Exceptions\AlunoDuplicado;
use App\Dominio\Aluno\Exceptions\FaixaAlteradaForaDaGraduacao;

final readonly class AlunoApplicationService
{
    public function __construct(private AlunoRepositorio $alunos) {}

    public function cadastrar(int $academiaId, AlunoInput $input): Aluno
    {
        $this->validarUnicidade($academiaId, $input, null);

        return $this->alunos->salvar($this->montar($academiaId, $input));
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

        $this->validarUnicidade($academiaId, $input, $id);

        return $this->alunos->salvar($this->montar($academiaId, $input, $anterior));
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
        );
    }
}
