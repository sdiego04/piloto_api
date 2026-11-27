<?php   

namespace App\Dominio\ObjetoDeValor;

readonly class PessoaJuridica
{
    private Cnpj $cnpj;
    private string $razaoSocial;
    private string $nomeFantasia;
    private string $inscricaoEstadual;

    public function __construct(Cnpj $cnpj, string $razaoSocial, string $nomeFantasia, string $inscricaoEstadual)
    {
        $this->cnpj = $cnpj;
        $this->razaoSocial = $razaoSocial;
        $this->nomeFantasia = $nomeFantasia;
        $this->inscricaoEstadual = $inscricaoEstadual;
    }

    public function getCnpj(): Cnpj
    {
        return $this->cnpj;
    }

    public function getRazaoSocial(): string
    {
        return $this->razaoSocial;
    }

    public function getNomeFantasia(): string
    {
        return $this->nomeFantasia;
    }
    
    public function getInscricaoEstadual(): string
    {
        return $this->inscricaoEstadual;
    }
}