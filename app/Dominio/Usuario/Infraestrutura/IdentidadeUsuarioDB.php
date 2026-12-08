<?php

declare(strict_types=1);

namespace App\Dominio\Usuario\Infraestrutura;

use App\Dominio\Usuario\Application\IdentidadeUsuario;
use App\Dominio\Usuario\Application\UsuarioAutenticado;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use stdClass;

final class IdentidadeUsuarioDB implements IdentidadeUsuario
{
    public function buscarPorEmail(string $email): ?UsuarioAutenticado
    {
        $usuario = DB::table('usuarios')->where('email', $email)->first();

        return $usuario === null ? null : $this->mapear($usuario);
    }

    public function buscarPorId(int $id): ?UsuarioAutenticado
    {
        $usuario = DB::table('usuarios')->where('id', $id)->first();

        return $usuario === null ? null : $this->mapear($usuario);
    }

    public function criar(int $academiaId, string $nome, string $email, string $tipoPessoa, string $documento, bool $administrador = false): UsuarioAutenticado
    {
        $id = DB::table('usuarios')->insertGetId([
            'uid' => (string) Str::uuid(),
            'academia_id' => $academiaId,
            'administrador' => $administrador,
            'nome' => $nome,
            'email' => $email,
            'tipo_pessoa' => $tipoPessoa === 'fisica' ? 0 : 1,
            'cpf' => $tipoPessoa === 'fisica' ? $documento : null,
            'cnpj' => $tipoPessoa === 'juridica' ? $documento : null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return new UsuarioAutenticado((int) $id, $academiaId, $email, $nome, $administrador);
    }

    private function mapear(stdClass $usuario): UsuarioAutenticado
    {
        return new UsuarioAutenticado(
            (int) $usuario->id,
            $usuario->academia_id === null ? null : (int) $usuario->academia_id,
            $usuario->email,
            $usuario->nome ?? $usuario->nome_fantasia ?? $usuario->email,
            (bool) $usuario->administrador,
        );
    }
}
