<?php

namespace App\Dominio\Prajied\Infraestrutura;

use App\Dominio\Prajied\Contratos\RepositorioExameGraduacao;
use App\Dominio\Prajied\Entidades\ExameGraduacao;
use DateTime;
use Illuminate\Support\Facades\DB;

class RepositorioExameGraduacaoDB implements RepositorioExameGraduacao
{
    private string $tabela = 'exames_graduacao';

    public function salvar(ExameGraduacao $exame): void
    {
        DB::table($this->tabela)->insert([
            'aluno_id' => $exame->getAlunoId(),
            'prajied_atual_id' => $exame->getPrajiedAtualId(),
            'prajied_proxima_id' => $exame->getPrajiedProximaId(),
            'data_exame' => $exame->getDataExame()->format('Y-m-d'),
            'hora_exame' => $exame->getHoraExame(),
            'status' => $exame->getStatus(),
            'created_at' => $exame->getDataCriacao(),
            'updated_at' => $exame->getDataAtualizacao(),
        ]);
    }

    public function atualizar(ExameGraduacao $exame): void
    {
        DB::table($this->tabela)
            ->where('id', $exame->getId())
            ->update([
                'aluno_id' => $exame->getAlunoId(),
                'prajied_atual_id' => $exame->getPrajiedAtualId(),
                'prajied_proxima_id' => $exame->getPrajiedProximaId(),
                'data_exame' => $exame->getDataExame()->format('Y-m-d'),
                'hora_exame' => $exame->getHoraExame(),
                'status' => $exame->getStatus(),
                'updated_at' => $exame->getDataAtualizacao(),
            ]);
    }

    public function obterPorId(int $id): ?ExameGraduacao
    {
        $registro = DB::table($this->tabela)->find($id);

        if (!$registro) {
            return null;
        }

        return $this->mapearParaEntidade($registro);
    }

    public function obterPorAluno(int $alunoId): array
    {
        return DB::table($this->tabela)
            ->where('aluno_id', $alunoId)
            ->orderBy('data_exame', 'desc')
            ->get()
            ->map(fn($registro) => $this->mapearParaEntidade($registro))
            ->toArray();
    }

    public function obterProximos(): array
    {
        return DB::table($this->tabela)
            ->where('status', 'agendado')
            ->where('data_exame', '>=', now()->format('Y-m-d'))
            ->orderBy('data_exame')
            ->get()
            ->map(fn($registro) => $this->mapearParaEntidade($registro))
            ->toArray();
    }

    public function deletar(int $id): void
    {
        DB::table($this->tabela)->delete($id);
    }

    public function listar(int $pagina = 1, int $limite = 10): array
    {
        $offset = ($pagina - 1) * $limite;

        return DB::table($this->tabela)
            ->orderBy('data_exame', 'desc')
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

    public function contarPorStatus(string $status): int
    {
        return DB::table($this->tabela)
            ->where('status', $status)
            ->count();
    }

    private function mapearParaEntidade($registro): ExameGraduacao
    {
        return ExameGraduacao::deBd(
            $registro->id,
            $registro->aluno_id,
            $registro->prajied_atual_id,
            $registro->prajied_proxima_id,
            new DateTime($registro->data_exame),
            $registro->hora_exame,
            $registro->status,
            new DateTime($registro->created_at),
            new DateTime($registro->updated_at)
        );
    }
}
