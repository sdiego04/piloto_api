<?php

declare(strict_types=1);

namespace App\Dominio\Contrato\Infraestrutura;

use App\Dominio\Contrato\Contratos\ModelosContratoRepositorio;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use stdClass;

final class ModelosContratoDB implements ModelosContratoRepositorio
{
    public function listar(int $academiaId): array
    {
        return DB::table('modelos_contrato')->where('academia_id', $academiaId)->orderBy('nome')->get()
            ->map(fn (stdClass $modelo): array => $this->mapear($modelo))->all();
    }

    public function buscar(int $academiaId, string $id): ?array
    {
        $modelo = DB::table('modelos_contrato')->where('academia_id', $academiaId)->where('uid', $id)->first();

        return $modelo === null ? null : $this->mapear($modelo);
    }

    public function criar(int $academiaId, string $nome, string $conteudo): array
    {
        $id = (string) Str::uuid();
        DB::table('modelos_contrato')->insert([
            'uid' => $id, 'academia_id' => $academiaId, 'nome' => $nome, 'conteudo' => $conteudo,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        return ['id' => $id, 'nome' => $nome, 'conteudo' => $conteudo, 'padrao' => false];
    }

    public function atualizar(int $academiaId, string $id, string $nome, string $conteudo): ?array
    {
        $query = DB::table('modelos_contrato')->where('academia_id', $academiaId)->where('uid', $id);
        if (! $query->exists()) {
            return null;
        }
        $query->update(['nome' => $nome, 'conteudo' => $conteudo, 'updated_at' => now()]);

        return ['id' => $id, 'nome' => $nome, 'conteudo' => $conteudo, 'padrao' => false];
    }

    public function excluir(int $academiaId, string $id): bool
    {
        return DB::table('modelos_contrato')->where('academia_id', $academiaId)->where('uid', $id)->delete() > 0;
    }

    private function mapear(stdClass $modelo): array
    {
        return ['id' => $modelo->uid, 'nome' => $modelo->nome, 'conteudo' => $modelo->conteudo, 'padrao' => false];
    }
}
