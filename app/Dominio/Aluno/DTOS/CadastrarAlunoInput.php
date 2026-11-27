<?php

namespace App\Dominio\Aluno\DTOs;

readonly class CadastrarAlunoInput
{
    public function __construct(
        public string $nomeCompleto,
        public string $cpf,
        public string $dataNascimento,
        public string $email,
        public string $telefone,
        public string $cep,
        public string $rua,
        public string $numero,
        public string $cidade,
        public string $nomeEmergencia,
        public string $telefoneEmergencia,
        public string $plano,
        public string $nomeTurma,
        public string $faixa,
        public string $dataInicio,
        public int $diaVencimento,
        public string $notasLesao = '',
        public bool $certificadoMedico = false
    ) {}
}
