<?php

namespace App\Dominio\Usuario\Entidades;

use App\Dominio\ObjetoDeValor\Email;
use App\Dominio\ObjetoDeValor\Telefone;
use App\Dominio\ObjetoDeValor\Status;
use App\Dominio\ObjetoDeValor\Cpf;
use App\Dominio\ObjetoDeValor\TipoPessoa;
use App\Dominio\ObjetoDeValor\Cnpj;
use App\Dominio\ObjetoDeValor\PessoaFisica;
use App\Dominio\ObjetoDeValor\PessoaJuridica;

class Usuario
{
    private ?int $id = null;
    private string $uid;
    private int $id_pai;
    private int $id_perfil;
    private Cpf $cpf;
    private string $rg;
    private string $dataNascimento;
    private string $sexo;
    private Cnpj $cnpj;
    private Cpf $cpf_representante;
    private string $primeiroNomeRepresentante;
    private string $sobrenomeRepresentante;
    private string $razaoSocial;
    private string $nomeFantasia;
    private TipoPessoa $tipoPessoa;
    private ?string $primeiroNome = null;
    private ?string $sobrenome = null;
    private ?Email $email = null;
    private string $senha;
    private Telefone $telefone;
    private string $endereco;
    private Status $status;

    private function __construct(
        string $code,
        string $email,
        TipoPessoa $tipo,
        ?PessoaFisica $dadosPF = null,
        ?PessoaJuridica $dadosPJ = null
    ) {
        $this->uid = $code;
        $this->email = new Email($email);
        $this->tipoPessoa = $tipo;

        if ($dadosPF !== null) {
            $this->cpf = $dadosPF->getCpf();
            $this->primeiroNome = $dadosPF->getPrimeiroNome();
            $this->sobrenome = $dadosPF->getSobrenome();
            $this->dataNascimento = $dadosPF->getDataNascimento();
        }

        if ($dadosPJ !== null) {
            $this->cnpj = $dadosPJ->getCnpj();
            $this->razaoSocial = $dadosPJ->getRazaoSocial();
            $this->nomeFantasia = $dadosPJ->getNomeFantasia();
        }
    }

    public static function criarPessoaFisica(
        string $code, 
        string $email, 
        PessoaFisica $dadosPF
    ): self {
        return new self($code, $email, TipoPessoa::FISICA, dadosPF: $dadosPF);
    }

    public static function criarPessoaJuridica(
        string $code, 
        string $email, 
        PessoaJuridica $dadosPJ
    ): self {
        return new self($code, $email, TipoPessoa::JURIDICA, dadosPJ: $dadosPJ);
    }

    public function getUid(): string
    {
        return $this->uid;
    }
    
    public function getNome(): ?string
    {
        return ($this->primeiroNome ?? '') . ' ' . ($this->sobrenome ?? '');
    }
    
    public function getEmail(): ?string
    {
        return $this->email?->__toString();
    }

    public function getTipoPessoa(): TipoPessoa
    {
        return $this->tipoPessoa;
    }

    public function getStatus(): Status
    {
        return $this->status;
    }

    public function getSenha(): string
    {
        return $this->senha;
    }
}