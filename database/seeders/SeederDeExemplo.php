<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

abstract class SeederDeExemplo extends Seeder
{
    protected const NOME_ACADEMIA = 'Academia Exemplo (Seed)';

    protected const EMAIL_USUARIO = 'responsavel.seed@example.com';

    protected const UID_USUARIO = 'a7460c12-90be-46ff-9e97-e7c08342ed11';

    final public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            throw new RuntimeException('Os seeders de exemplo só podem ser executados em ambiente local ou de testes.');
        }

        $this->semear();
    }

    abstract protected function semear(): void;

    protected function academiaId(): int
    {
        $ids = DB::table('academias')->where('nome', self::NOME_ACADEMIA)->pluck('id');
        if ($ids->count() !== 1) {
            throw new RuntimeException('Esperada uma única academia de exemplo. Execute AcademiaSeeder primeiro.');
        }

        return (int) $ids->first();
    }
}
