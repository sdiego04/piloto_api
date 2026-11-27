<?php

namespace App\Dominio\Autenticacao\Infraestrutura;

use App\Dominio\Autenticacao\Contratos\RepositorioAutenticacao;
use App\Dominio\Autenticacao\Entidades\Autenticacao;
use Illuminate\Support\Facades\DB;
use DateTime;

class RepositorioAutenticacaoDB implements RepositorioAutenticacao
{
    private string $tabela = 'autenticacoes';

    public function salvar(Autenticacao $autenticacao): void
    {
        DB::table($this->tabela)->insert([
            'usuario_id' => $autenticacao->getUsuarioId(),
            'senha_hash' => $autenticacao->getSenha()->getHash(),
            'token' => $autenticacao->getToken()?->getValor(),
            'data_expiracao_token' => $autenticacao->getToken()?->getDataExpiracao(),
            'ativo' => $autenticacao->isAtivo(),
            'created_at' => $autenticacao->getDataCriacao(),
            'updated_at' => $autenticacao->getDataAtualizacao(),
        ]);
    }

    public function atualizar(Autenticacao $autenticacao): void
    {
        DB::table($this->tabela)
            ->where('id', $autenticacao->getId())
            ->update([
                'senha_hash' => $autenticacao->getSenha()->getHash(),
                'token' => $autenticacao->getToken()?->getValor(),
                'data_expiracao_token' => $autenticacao->getToken()?->getDataExpiracao(),
                'ativo' => $autenticacao->isAtivo(),
                'updated_at' => $autenticacao->getDataAtualizacao(),
            ]);
    }

    public function obterPorId(int $id): ?Autenticacao
    {
        $registro = DB::table($this->tabela)->find($id);

        if (!$registro) {
            return null;
        }

        return $this->mapearParaEntidade($registro);
    }

    public function obterPorUsuarioId(int $usuarioId): ?Autenticacao
    {
        $registro = DB::table($this->tabela)
            ->where('usuario_id', $usuarioId)
            ->first();

        if (!$registro) {
            return null;
        }

        return $this->mapearParaEntidade($registro);
    }

    public function obterPorToken(string $token): ?Autenticacao
    {
        $registro = DB::table($this->tabela)
            ->where('token', $token)
            ->first();

        if (!$registro) {
            return null;
        }

        return $this->mapearParaEntidade($registro);
    }

    public function deletar(int $id): void
    {
        DB::table($this->tabela)->delete($id);
    }

    public function listar(int $pagina = 1, int $limite = 10): array
    {
        $offset = ($pagina - 1) * $limite;

        return DB::table($this->tabela)
            ->offset($offset)
            ->limit($limite)
            ->get()
            ->map(fn($registro) => $this->mapearParaEntidade($registro))
            ->toArray();
    }

    public function contar(): int
    {
        return DB::table($this->tabela)->count();
    }

    private function mapearParaEntidade($registro): Autenticacao
    {
        return Autenticacao::deBd(
            $registro->id,
            $registro->usuario_id,
            $registro->senha_hash,
            $registro->token,
            $registro->data_expiracao_token,
            new DateTime($registro->created_at),
            new DateTime($registro->updated_at),
            (bool) $registro->ativo
        );
    }
}
