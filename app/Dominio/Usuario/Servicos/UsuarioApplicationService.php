<?php

namespace App\Dominio\Usuario\Servicos;

use App\Dominio\ObjetoDeValor\Cnpj;
use App\Dominio\ObjetoDeValor\Uid;
use App\Dominio\ObjetoDeValor\PessoaFisica;
use App\Dominio\ObjetoDeValor\Cpf;
use App\Dominio\ObjetoDeValor\PessoaJuridica;
use App\Dominio\Usuario\Entidades\Usuario;
use App\Dominio\Usuario\DTOs\CadastrarPessoaFisicaInput;
use App\Dominio\Usuario\DTOs\CadastrarPessoaJuridicaInput;
use App\Dominio\Usuario\Infraestrutura\UsuarioMapper;

class UsuarioApplicationService
{
    public function __construct(
        private UsuarioDomainService $usuarioDomainService,
    ) {}

    public function buscarUsuarioPorId(string $id): ?object
    {
        $usuario = $this->usuarioDomainService->buscarUsuarioPorId($id);
        if (!$usuario) {
            return null;
        }
        return (object) UsuarioMapper::toWebResponse($usuario);
    }
    
    public function cadastrarUsuarioFisico(CadastrarPessoaFisicaInput $dados): void
    {
        // 1. Cria o Value Object (já valida regras internas de CPF)
        $dadosPF = new PessoaFisica(
            cpf: new Cpf($dados->cpf),
            primeiroNome: $dados->nome,
            sobrenome: $dados->sobrenome,
            dataNascimento: $dados->dataNascimento
        );

        // 2. Cria a Entidade Raiz do Agregado via Factory
        $usuario = Usuario::criarPessoaFisica(
            code: (string) Uid::gerar(),
            email: $dados->email,
            dadosPF: $dadosPF
        );

        // 3. Passa para o Serviço de Domínio aplicar as regras de negócio
        $this->usuarioDomainService->registrarUsuario($usuario);
    }

    public function cadastrarUsuarioJuridico(CadastrarPessoaJuridicaInput $dados): void
    {
        $dadosPJ = new PessoaJuridica(
            cnpj: new Cnpj($dados->cnpj),
            razaoSocial: $dados->razaoSocial,
            nomeFantasia: $dados->nomeFantasia,
            inscricaoEstadual: $dados->inscricaoEstadual
        );

        $usuario = Usuario::criarPessoaJuridica(
            code: (string) Uid::gerar(),
            email: $dados->email,
            dadosPJ: $dadosPJ
        );

        $this->usuarioDomainService->registrarUsuario($usuario);
    }
}
