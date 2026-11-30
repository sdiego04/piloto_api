<?php

namespace App\Dominio\Aluno\DTOs;

readonly class AlunoOutput implements \JsonSerializable
{
    public function __construct(
        public string $id,
        public string $nomeCompleto,
        public string $cpf,
        public string $dataNascimento,
        public string $email,
        public string $telefone,
        public string $cidade,
        public string $plano,
        public string $faixa,
        public string $nivel,
        public string $status,
        public string $dataInicio,
        public string $dataUltimoTreinamento,
        public int $diaVencimento,
        public string $nomeEmergencia = '',
        public string $telefoneEmergencia = '',
        public string $nomeTurma = '',
        public string $cep = '',
        public string $rua = '',
        public string $numero = '',
        public string $notasLesao = '',
        public bool $certificadoMedico = false,
        public ?string $dataCriacao = null,
        public ?string $dataAtualizacao = null
    ) {}

    public function jsonSerialize(): array
    {
        return get_object_vars($this);
    }
}
