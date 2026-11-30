<?php

namespace App\Dominio\Aluno\Servicos;

use App\Dominio\Aluno\Contratos\AlunoRepositorio;
use App\Dominio\Aluno\Entidades\Aluno;

class AlunoDomainService
{
    public function __construct(
        private AlunoRepositorio $alunoRepositorio
    ) {}

    public function registrarAluno(Aluno $aluno): void
    {
        // Validar regras de negócio
        $this->validarCpfUnico($aluno);
        $this->validarEmailUnico($aluno);

        $this->alunoRepositorio->salvar($aluno);
    }

    public function atualizarAluno(Aluno $aluno): void
    {
        $this->validarEmailUnico($aluno);

        $this->alunoRepositorio->atualizar($aluno);
    }

    public function resolver(string $referencia): ?Aluno
    {
        if (ctype_digit($referencia)) {
            return $this->alunoRepositorio->buscarPorId((int) $referencia);
        }

        return $this->alunoRepositorio->buscarPorUid($referencia);
    }

    public function deletarAluno(int $id): void
    {
        $aluno = $this->alunoRepositorio->buscarPorId($id);
        if (!$aluno) {
            throw new \DomainException("Aluno com ID {$id} não encontrado.");
        }

        $this->alunoRepositorio->deletar($id);
    }

    public function buscarAlunoPorId(int $id): ?Aluno
    {
        return $this->alunoRepositorio->buscarPorId($id);
    }

    public function buscarAlunoPorUid(string $uid): ?Aluno
    {
        return $this->alunoRepositorio->buscarPorUid($uid);
    }

    public function listarAlunos(int $page = 1, int $pageSize = 10, ?string $filtro = null): array
    {
        return $this->alunoRepositorio->buscarTodos($page, $pageSize, $filtro);
    }

    public function contarAlunos(?string $filtro = null): int
    {
        return $this->alunoRepositorio->contar($filtro);
    }

    private function validarCpfUnico(Aluno $aluno): void
    {
        $existente = $this->alunoRepositorio->buscarPorCpf((string) $aluno->getCpf());
        if ($existente && $existente->getId() !== $aluno->getId()) {
            throw new \DomainException('CPF já registrado no sistema.');
        }
    }

    private function validarEmailUnico(Aluno $aluno): void
    {
        $existente = $this->alunoRepositorio->buscarPorEmail((string) $aluno->getEmail());
        if ($existente && $existente->getId() !== $aluno->getId()) {
            throw new \DomainException('E-mail já registrado no sistema.');
        }
    }
}
