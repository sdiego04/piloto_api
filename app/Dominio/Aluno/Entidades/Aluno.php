<?php

declare(strict_types=1);

namespace App\Dominio\Aluno\Entidades;

use App\Dominio\Aluno\ObjetoDeValor\Endereco;
use App\Dominio\Aluno\ObjetoDeValor\Responsavel;

final readonly class Aluno
{
    public function __construct(
        public ?string $id,
        public int $academiaId,
        public string $nomeCompleto,
        public string $cpf,
        public string $dataNascimento,
        public string $email,
        public string $telefone,
        public Endereco $endereco,
        public string $nomeEmergencia,
        public string $telefoneEmergencia,
        public Plano $plano,
        public string $nomeTurma,
        public Faixa $faixa,
        public string $dataInicio,
        public int $diaVencimento,
        public string $notasLesao,
        public bool $certificadoMedico,
        public string $status = 'active',
        public ?string $dataUltimoTreinamento = null,
        public ?Responsavel $responsavel = null,
    ) {}
}
