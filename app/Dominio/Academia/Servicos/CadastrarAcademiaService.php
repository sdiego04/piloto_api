<?php

declare(strict_types=1);

namespace App\Dominio\Academia\Servicos;

use App\Dominio\Academia\Contratos\RepositorioAcademia;
use App\Dominio\Academia\Contratos\Transacao;
use App\Dominio\Academia\DTOS\CadastrarAcademiaInput;
use App\Dominio\Autenticacao\DTOS\Sessao;
use App\Dominio\Autenticacao\Servicos\AutenticacaoService;
use App\Dominio\Usuario\Application\IdentidadeUsuario;
use LogicException;

final readonly class CadastrarAcademiaService
{
    public function __construct(
        private RepositorioAcademia $academias,
        private IdentidadeUsuario $usuarios,
        private AutenticacaoService $autenticacao,
        private Transacao $transacao,
    ) {}

    public function executar(CadastrarAcademiaInput $input): Sessao
    {
        return $this->transacao->executar(function () use ($input): Sessao {
            $academiaId = $this->academias->criar($input->nomeAcademia);
            $usuario = $this->usuarios->criar(
                $academiaId,
                $input->nomeUsuario,
                $input->email,
                $input->tipoPessoa,
                $input->documento,
                administrador: true,
            );
            $this->autenticacao->criarCredencial($usuario->id, $input->senha);

            return $this->autenticacao->login($input->email, $input->senha)
                ?? throw new LogicException('Não foi possível iniciar a sessão criada.');
        });
    }
}
