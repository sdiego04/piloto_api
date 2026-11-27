<?php

namespace App\Dominio\Aluno\DTOs;

readonly class AtualizarAlunoInput
{
    public function __construct(
        public string $nomeCompleto,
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
        public int $diaVencimento,
        public string $notasLesao = '',
        public bool $certificadoMedico = false
    ) {}
}
