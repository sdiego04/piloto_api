<?php

namespace App\Dominio\Prajied\Entidades;

use DateTime;

class ExameGraduacao
{
    private int $id;
    private int $alunoId;
    private int $prajiedAtualId;
    private int $prajiedProximaId;
    private DateTime $dataExame;
    private string $horaExame;
    private string $status;
    private DateTime $dataCriacao;
    private DateTime $dataAtualizacao;

    private function __construct(
        int $alunoId,
        int $prajiedAtualId,
        int $prajiedProximaId,
        DateTime $dataExame,
        string $horaExame
    ) {
        if ($prajiedAtualId === $prajiedProximaId) {
            throw new \DomainException("Prajied atual e próxima devem ser diferentes");
        }

        $this->alunoId = $alunoId;
        $this->prajiedAtualId = $prajiedAtualId;
        $this->prajiedProximaId = $prajiedProximaId;
        $this->dataExame = $dataExame;
        $this->horaExame = $horaExame;
        $this->status = 'agendado';
        $this->dataCriacao = new DateTime();
        $this->dataAtualizacao = new DateTime();
    }

    public static function criar(
        int $alunoId,
        int $prajiedAtualId,
        int $prajiedProximaId,
        DateTime $dataExame,
        string $horaExame
    ): self {
        return new self($alunoId, $prajiedAtualId, $prajiedProximaId, $dataExame, $horaExame);
    }

    public static function deBd(
        int $id,
        int $alunoId,
        int $prajiedAtualId,
        int $prajiedProximaId,
        DateTime $dataExame,
        string $horaExame,
        string $status,
        DateTime $dataCriacao,
        DateTime $dataAtualizacao
    ): self {
        $exame = new self($alunoId, $prajiedAtualId, $prajiedProximaId, $dataExame, $horaExame);
        $exame->id = $id;
        $exame->status = $status;
        $exame->dataCriacao = $dataCriacao;
        $exame->dataAtualizacao = $dataAtualizacao;

        return $exame;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getAlunoId(): int
    {
        return $this->alunoId;
    }

    public function getPrajiedAtualId(): int
    {
        return $this->prajiedAtualId;
    }

    public function getPrajiedProximaId(): int
    {
        return $this->prajiedProximaId;
    }

    public function getDataExame(): DateTime
    {
        return $this->dataExame;
    }

    public function getHoraExame(): string
    {
        return $this->horaExame;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getDataCriacao(): DateTime
    {
        return $this->dataCriacao;
    }

    public function getDataAtualizacao(): DateTime
    {
        return $this->dataAtualizacao;
    }

    public function marcarRealizado(): void
    {
        $this->status = 'realizado';
        $this->dataAtualizacao = new DateTime();
    }

    public function marcarReprovado(): void
    {
        $this->status = 'reprovado';
        $this->dataAtualizacao = new DateTime();
    }

    public function marcarCancelado(): void
    {
        $this->status = 'cancelado';
        $this->dataAtualizacao = new DateTime();
    }
}
