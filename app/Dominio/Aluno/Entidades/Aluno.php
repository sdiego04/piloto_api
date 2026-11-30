<?php

namespace App\Dominio\Aluno\Entidades;

use App\Dominio\ObjetoDeValor\Cpf;
use App\Dominio\ObjetoDeValor\Email;
use App\Dominio\ObjetoDeValor\Telefone;

class Aluno
{
    private ?int $id = null;
    private string $uid;
    private string $nomeCompleto;
    private Cpf $cpf;
    private string $dataNascimento;
    private Email $email;
    private Telefone $telefone;
    private string $cep;
    private string $rua;
    private string $numero;
    private string $cidade;
    private string $nomeEmergencia;
    private Telefone $telefoneEmergencia;
    private Plano $plano;
    private string $nomeTurma;
    private Faixa $faixa;
    private Nivel $nivel;
    private StatusAluno $status;
    private string $dataInicio;
    private int $diaVencimento;
    private string $notasLesao;
    private bool $certificadoMedico;
    private string $dataUltimoTreinamento;
    private \DateTime $dataCriacao;
    private ?\DateTime $dataAtualizacao = null;

    private function __construct(
        string $uid,
        string $nomeCompleto,
        Cpf $cpf,
        string $dataNascimento,
        Email $email,
        Telefone $telefone,
        string $cep,
        string $rua,
        string $numero,
        string $cidade,
        string $nomeEmergencia,
        Telefone $telefoneEmergencia,
        Plano $plano,
        string $nomeTurma,
        Faixa $faixa,
        Nivel $nivel,
        string $dataInicio,
        int $diaVencimento,
        string $notasLesao = '',
        bool $certificadoMedico = false
    ) {
        $this->uid = $uid;
        $this->nomeCompleto = $nomeCompleto;
        $this->cpf = $cpf;
        $this->dataNascimento = $dataNascimento;
        $this->email = $email;
        $this->telefone = $telefone;
        $this->cep = $cep;
        $this->rua = $rua;
        $this->numero = $numero;
        $this->cidade = $cidade;
        $this->nomeEmergencia = $nomeEmergencia;
        $this->telefoneEmergencia = $telefoneEmergencia;
        $this->plano = $plano;
        $this->nomeTurma = $nomeTurma;
        $this->faixa = $faixa;
        $this->nivel = $nivel;
        $this->status = StatusAluno::ativo();
        $this->dataInicio = $dataInicio;
        $this->diaVencimento = $diaVencimento;
        $this->notasLesao = $notasLesao;
        $this->certificadoMedico = $certificadoMedico;
        $this->dataUltimoTreinamento = '';
        $this->dataCriacao = new \DateTime();
    }

    public static function registrar(
        string $uid,
        string $nomeCompleto,
        Cpf $cpf,
        string $dataNascimento,
        Email $email,
        Telefone $telefone,
        string $cep,
        string $rua,
        string $numero,
        string $cidade,
        string $nomeEmergencia,
        Telefone $telefoneEmergencia,
        Plano $plano,
        string $nomeTurma,
        Faixa $faixa,
        Nivel $nivel,
        string $dataInicio,
        int $diaVencimento,
        string $notasLesao = '',
        bool $certificadoMedico = false
    ): self {
        return new self(
            uid: $uid,
            nomeCompleto: $nomeCompleto,
            cpf: $cpf,
            dataNascimento: $dataNascimento,
            email: $email,
            telefone: $telefone,
            cep: $cep,
            rua: $rua,
            numero: $numero,
            cidade: $cidade,
            nomeEmergencia: $nomeEmergencia,
            telefoneEmergencia: $telefoneEmergencia,
            plano: $plano,
            nomeTurma: $nomeTurma,
            faixa: $faixa,
            nivel: $nivel,
            dataInicio: $dataInicio,
            diaVencimento: $diaVencimento,
            notasLesao: $notasLesao,
            certificadoMedico: $certificadoMedico
        );
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getUid(): string
    {
        return $this->uid;
    }

    public function getNomeCompleto(): string
    {
        return $this->nomeCompleto;
    }

    public function getCpf(): Cpf
    {
        return $this->cpf;
    }

    public function getDataNascimento(): string
    {
        return $this->dataNascimento;
    }

    public function getEmail(): Email
    {
        return $this->email;
    }

    public function getTelefone(): Telefone
    {
        return $this->telefone;
    }

    public function getCep(): string
    {
        return $this->cep;
    }

    public function getRua(): string
    {
        return $this->rua;
    }

    public function getNumero(): string
    {
        return $this->numero;
    }

    public function getCidade(): string
    {
        return $this->cidade;
    }

    public function getNomeEmergencia(): string
    {
        return $this->nomeEmergencia;
    }

    public function getTelefoneEmergencia(): Telefone
    {
        return $this->telefoneEmergencia;
    }

    public function getPlano(): Plano
    {
        return $this->plano;
    }

    public function getNomeTurma(): string
    {
        return $this->nomeTurma;
    }

    public function getFaixa(): Faixa
    {
        return $this->faixa;
    }

    public function getNivel(): Nivel
    {
        return $this->nivel;
    }

    public function getStatus(): StatusAluno
    {
        return $this->status;
    }

    public function getDataInicio(): string
    {
        return $this->dataInicio;
    }

    public function getDiaVencimento(): int
    {
        return $this->diaVencimento;
    }

    public function getNotasLesao(): string
    {
        return $this->notasLesao;
    }

    public function getCertificadoMedico(): bool
    {
        return $this->certificadoMedico;
    }

    public function getDataUltimoTreinamento(): string
    {
        return $this->dataUltimoTreinamento;
    }

    public function getDataCriacao(): \DateTime
    {
        return $this->dataCriacao;
    }

    public function getDataAtualizacao(): ?\DateTime
    {
        return $this->dataAtualizacao;
    }

    public function atualizar(
        string $nomeCompleto,
        string $dataNascimento,
        Email $email,
        Telefone $telefone,
        string $cep,
        string $rua,
        string $numero,
        string $cidade,
        string $nomeEmergencia,
        Telefone $telefoneEmergencia,
        Plano $plano,
        string $nomeTurma,
        Faixa $faixa,
        Nivel $nivel,
        int $diaVencimento,
        string $notasLesao = '',
        bool $certificadoMedico = false
    ): void {
        $this->nomeCompleto = $nomeCompleto;
        $this->dataNascimento = $dataNascimento;
        $this->email = $email;
        $this->telefone = $telefone;
        $this->cep = $cep;
        $this->rua = $rua;
        $this->numero = $numero;
        $this->cidade = $cidade;
        $this->nomeEmergencia = $nomeEmergencia;
        $this->telefoneEmergencia = $telefoneEmergencia;
        $this->plano = $plano;
        $this->nomeTurma = $nomeTurma;
        $this->faixa = $faixa;
        $this->nivel = $nivel;
        $this->diaVencimento = $diaVencimento;
        $this->notasLesao = $notasLesao;
        $this->certificadoMedico = $certificadoMedico;
        $this->dataAtualizacao = new \DateTime();
    }

    public function registrarTreinamento(string $data): void
    {
        $this->dataUltimoTreinamento = $data;
        $this->dataAtualizacao = new \DateTime();
    }

    public function marcarComVencimento(): void
    {
        $this->status = StatusAluno::vencido();
        $this->dataAtualizacao = new \DateTime();
    }

    public function marcarComoAtivo(): void
    {
        $this->status = StatusAluno::ativo();
        $this->dataAtualizacao = new \DateTime();
    }

    public function reidratar(
        int $id,
        StatusAluno $status,
        string $dataUltimoTreinamento,
        \DateTime $dataCriacao,
        ?\DateTime $dataAtualizacao
    ): void {
        $this->id = $id;
        $this->status = $status;
        $this->dataUltimoTreinamento = $dataUltimoTreinamento;
        $this->dataCriacao = $dataCriacao;
        $this->dataAtualizacao = $dataAtualizacao;
    }
}
