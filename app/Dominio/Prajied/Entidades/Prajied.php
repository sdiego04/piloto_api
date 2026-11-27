<?php

namespace App\Dominio\Prajied\Entidades;

use App\Dominio\Prajied\ValueObjects\Cor;
use App\Dominio\Prajied\ValueObjects\NomePrajied;
use App\Dominio\Prajied\ValueObjects\Posicao;
use DateTime;

class Prajied
{
    private int $id;
    private NomePrajied $nome;
    private Cor $cor;
    private ?Cor $corSecundaria;
    private Posicao $posicao;
    private int $totalAlunos;
    private DateTime $dataCriacao;
    private DateTime $dataAtualizacao;
    private bool $ativo;

    private function __construct(
        NomePrajied $nome,
        Cor $cor,
        ?Cor $corSecundaria,
        Posicao $posicao
    ) {
        $this->nome = $nome;
        $this->cor = $cor;
        $this->corSecundaria = $corSecundaria;
        $this->posicao = $posicao;
        $this->totalAlunos = 0;
        $this->dataCriacao = new DateTime();
        $this->dataAtualizacao = new DateTime();
        $this->ativo = true;
    }

    public static function criar(
        string $nome,
        string $corHex,
        ?string $corSecundariaHex = null
    ): self {
        $corObj = Cor::criar($corHex);
        $corSecObj = $corSecundariaHex ? Cor::criar($corSecundariaHex) : null;
        
        return new self(
            NomePrajied::criar($nome),
            $corObj,
            $corSecObj,
            Posicao::criar(0)
        );
    }

    public static function deBd(
        int $id,
        string $nome,
        string $corHex,
        ?string $corSecundariaHex,
        int $posicao,
        int $totalAlunos,
        DateTime $dataCriacao,
        DateTime $dataAtualizacao,
        bool $ativo
    ): self {
        $prajied = new self(
            NomePrajied::deBd($nome),
            Cor::deBd($corHex),
            $corSecundariaHex ? Cor::deBd($corSecundariaHex) : null,
            Posicao::deBd($posicao)
        );

        $prajied->id = $id;
        $prajied->totalAlunos = $totalAlunos;
        $prajied->dataCriacao = $dataCriacao;
        $prajied->dataAtualizacao = $dataAtualizacao;
        $prajied->ativo = $ativo;

        return $prajied;
    }

    public function getNome(): NomePrajied
    {
        return $this->nome;
    }

    public function getCor(): Cor
    {
        return $this->cor;
    }

    public function getCorSecundaria(): ?Cor
    {
        return $this->corSecundaria;
    }

    public function getPosicao(): Posicao
    {
        return $this->posicao;
    }

    public function getTotalAlunos(): int
    {
        return $this->totalAlunos;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getDataCriacao(): DateTime
    {
        return $this->dataCriacao;
    }

    public function getDataAtualizacao(): DateTime
    {
        return $this->dataAtualizacao;
    }

    public function isAtivo(): bool
    {
        return $this->ativo;
    }

    public function moverParaCima(): void
    {
        if ($this->posicao->getOrdem() === 0) {
            throw new \DomainException("Prajied já está na primeira posição");
        }

        $this->posicao = $this->posicao->decrementar();
        $this->dataAtualizacao = new DateTime();
    }

    public function moverParaBaixo(): void
    {
        $this->posicao = $this->posicao->incrementar();
        $this->dataAtualizacao = new DateTime();
    }

    public function incrementarAlunos(): void
    {
        $this->totalAlunos++;
        $this->dataAtualizacao = new DateTime();
    }

    public function decrementarAlunos(): void
    {
        if ($this->totalAlunos > 0) {
            $this->totalAlunos--;
        }
        $this->dataAtualizacao = new DateTime();
    }

    public function desativar(): void
    {
        $this->ativo = false;
        $this->dataAtualizacao = new DateTime();
    }

    public function ativar(): void
    {
        $this->ativo = true;
        $this->dataAtualizacao = new DateTime();
    }
}
