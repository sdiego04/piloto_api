<?php

declare(strict_types=1);

namespace App\Dominio\Aluno\DTOS;

use App\Dominio\Aluno\Entidades\Faixa;
use App\Dominio\Aluno\Entidades\Plano;
use App\Dominio\Aluno\ObjetoDeValor\Endereco;
use App\Dominio\Aluno\ObjetoDeValor\Responsavel;

final readonly class AlunoInput
{
    public function __construct(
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
        public ?Responsavel $responsavel = null,
        public ?string $modeloContratoId = null,
    ) {}
}
