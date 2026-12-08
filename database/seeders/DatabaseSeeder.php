<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;

final class DatabaseSeeder extends SeederDeExemplo
{
    protected function semear(): void
    {
        DB::transaction(fn () => $this->call([
            AcademiaSeeder::class,
            UsuarioSeeder::class,
            AutenticacaoSeeder::class,
            AlunoSeeder::class,
        ]));
    }
}
