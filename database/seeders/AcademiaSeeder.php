<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Dominio\Academia\Contratos\RepositorioAcademia;
use Illuminate\Support\Facades\DB;
use RuntimeException;

final class AcademiaSeeder extends SeederDeExemplo
{
    protected function semear(): void
    {
        $ids = DB::table('academias')->where('nome', self::NOME_ACADEMIA)->pluck('id');
        if ($ids->count() > 1) {
            throw new RuntimeException('Há mais de uma academia com o nome reservado para o seed.');
        }

        if ($ids->isEmpty()) {
            app(RepositorioAcademia::class)->criar(self::NOME_ACADEMIA);

            return;
        }

        $id = (int) $ids->first();
        $responsavelDeExemplo = DB::table('usuarios')->where('uid', self::UID_USUARIO)
            ->where('academia_id', $id)->exists();
        if (! $responsavelDeExemplo && (
            DB::table('usuarios')->where('academia_id', $id)->exists()
            || DB::table('alunos')->where('academia_id', $id)->exists()
        )) {
            throw new RuntimeException('O nome da academia de exemplo já está associado a outros dados.');
        }
    }
}
