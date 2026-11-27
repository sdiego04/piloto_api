<?php

namespace App\Dominio\Prajied\Infraestrutura;

use App\Dominio\Prajied\Contratos\RepositorioPrajied;
use App\Dominio\Prajied\Entidades\Prajied;
use DateTime;
use Illuminate\Support\Facades\DB;

class RepositorioPrajiedDB implements RepositorioPrajied
{
    private string $tabela = 'prajied';

    public function salvar(Prajied $prajied): void
    {
        $posicao = $this->contar();

        DB::table($this->tabela)->insert([
            'nome' => $prajied->getNome()->getNome(),
            'cor' => $prajied->getCor()->getHex(),
            'cor_secundaria' => $prajied->getCorSecundaria()?->getHex(),
            'posicao' => $posicao,
            'total_alunos' => $prajied->getTotalAlunos(),
            'ativo' => $prajied->isAtivo(),
            'created_at' => $prajied->getDataCriacao(),
            'updated_at' => $prajied->getDataAtualizacao(),
        ]);
    }

    public function atualizar(Prajied $prajied): void
    {
        DB::table($this->tabela)
            ->where('id', $prajied->getId())
            ->update([
                'nome' => $prajied->getNome()->getNome(),
                'cor' => $prajied->getCor()->getHex(),
                'cor_secundaria' => $prajied->getCorSecundaria()?->getHex(),
                'posicao' => $prajied->getPosicao()->getOrdem(),
                'total_alunos' => $prajied->getTotalAlunos(),
                'ativo' => $prajied->isAtivo(),
                'updated_at' => $prajied->getDataAtualizacao(),
            ]);
    }

    public function obterPorId(int $id): ?Prajied
    {
        $registro = DB::table($this->tabela)->find($id);

        if (!$registro) {
            return null;
        }

        return $this->mapearParaEntidade($registro);
    }

    public function obterTodos(): array
    {
        return DB::table($this->tabela)
            ->orderBy('posicao')
            ->get()
            ->map(fn($registro) => $this->mapearParaEntidade($registro))
            ->toArray();
    }

    public function obterPorPosicao(int $posicao): ?Prajied
    {
        $registro = DB::table($this->tabela)
            ->where('posicao', $posicao)
            ->first();

        if (!$registro) {
            return null;
        }

        return $this->mapearParaEntidade($registro);
    }

    public function obterProxima(int $posicaoAtual): ?Prajied
    {
        $registro = DB::table($this->tabela)
            ->where('posicao', '>', $posicaoAtual)
            ->orderBy('posicao')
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
            ->orderBy('posicao')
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

    public function existeNome(string $nome, ?int $excluindoId = null): bool
    {
        $query = DB::table($this->tabela)
            ->whereRaw('LOWER(nome) = LOWER(?)', [strtolower($nome)]);

        if ($excluindoId) {
            $query->where('id', '<>', $excluindoId);
        }

        return $query->exists();
    }

    private function mapearParaEntidade($registro): Prajied
    {
        return Prajied::deBd(
            $registro->id,
            $registro->nome,
            $registro->cor,
            $registro->cor_secundaria,
            $registro->posicao,
            $registro->total_alunos,
            new DateTime($registro->created_at),
            new DateTime($registro->updated_at),
            (bool) $registro->ativo
        );
    }
}
