<?php

namespace App\Dominio\Autenticacao\Servicos;

use App\Dominio\Autenticacao\Contratos\RepositorioAutenticacao;
use App\Dominio\Autenticacao\Entidades\Autenticacao;

class ServicoDominioCriarAutenticacao
{
    public function __construct(
        private RepositorioAutenticacao $repositorio
    ) {}

    public function executar(int $usuarioId, string $senha): Autenticacao
    {
        $autenticacaoExistente = $this->repositorio->obterPorUsuarioId($usuarioId);

        if ($autenticacaoExistente) {
            throw new \DomainException("Já existe autenticação para este usuário");
        }

        $autenticacao = Autenticacao::criar($usuarioId, $senha);
        $this->repositorio->salvar($autenticacao);

        return $autenticacao;
    }
}
