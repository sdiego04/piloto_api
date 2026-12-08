<?php

declare(strict_types=1);

namespace App\Dominio\Aluno\Infraestrutura;

use App\Dominio\Aluno\Contratos\GraduacaoRepositorio;
use App\Dominio\Aluno\DTOS\GraduacaoInput;
use App\Dominio\Aluno\Entidades\Faixa;
use App\Dominio\Aluno\Entidades\Graduacao;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use stdClass;

final class GraduacaoRepository implements GraduacaoRepositorio
{
    public function listar(int $academiaId, string $alunoId): ?array
    {
        $id = DB::table('alunos')->where('academia_id', $academiaId)->where('uid', $alunoId)->value('id');
        if ($id === null) {
            return null;
        }

        return $this->ordenadas((int) $id)->get()->map(
            fn (stdClass $registro): Graduacao => $this->entidade($registro)
        )->all();
    }

    public function registrar(int $academiaId, string $alunoId, GraduacaoInput $input): ?Graduacao
    {
        return DB::transaction(function () use ($academiaId, $alunoId, $input): ?Graduacao {
            $aluno = DB::table('alunos')->where('academia_id', $academiaId)
                ->where('uid', $alunoId)->lockForUpdate()->first();
            if ($aluno === null) {
                return null;
            }

            $uid = (string) Str::uuid();
            $id = DB::table('graduacoes')->insertGetId([
                'uid' => $uid,
                'aluno_id' => $aluno->id,
                'faixa' => $input->faixa->value,
                'grau' => $input->grau,
                'data_graduacao' => $input->data,
                'observacoes' => $input->observacoes,
                'origem' => 'registro',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $atual = $this->ordenadas((int) $aluno->id)->first();
            $faixa = Faixa::from($atual->faixa);
            DB::table('alunos')->where('id', $aluno->id)->update([
                'faixa' => $faixa->value,
                'nivel' => $faixa->nivel(),
                'updated_at' => now(),
            ]);

            return $this->entidade(DB::table('graduacoes')->where('id', $id)->first());
        });
    }

    private function ordenadas(int $alunoId): Builder
    {
        return DB::table('graduacoes')->where('aluno_id', $alunoId)
            ->orderByRaw('CASE WHEN data_graduacao IS NULL THEN 1 ELSE 0 END')
            ->orderByDesc('data_graduacao')->orderByDesc('id');
    }

    private function entidade(stdClass $registro): Graduacao
    {
        return new Graduacao(
            $registro->uid,
            Faixa::from($registro->faixa),
            $registro->grau === null ? null : (int) $registro->grau,
            $registro->data_graduacao,
            $registro->observacoes,
            $registro->origem,
        );
    }
}
