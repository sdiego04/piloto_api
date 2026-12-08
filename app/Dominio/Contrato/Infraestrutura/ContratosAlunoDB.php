<?php

declare(strict_types=1);

namespace App\Dominio\Contrato\Infraestrutura;

use App\Dominio\Contrato\Application\ContratosAluno;
use App\Dominio\Contrato\Exceptions\ContratoInvalido;
use App\Dominio\Contrato\Servicos\ModelosContratoService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final readonly class ContratosAlunoDB implements ContratosAluno
{
    public function __construct(private ModelosContratoService $modelos) {}

    public function buscar(int $academiaId, string $alunoId): ?array
    {
        $registro = DB::table('contratos_alunos')->where('academia_id', $academiaId)->where('aluno_uid', $alunoId)->first();
        if ($registro === null) {
            return null;
        }

        return [
            'id' => $registro->uid,
            'modeloNome' => $registro->modelo_nome,
            'conteudo' => $registro->conteudo,
            'responsavel' => $registro->responsavel === null ? null : json_decode($registro->responsavel, true, 512, JSON_THROW_ON_ERROR),
        ];
    }

    public function vincular(int $academiaId, string $alunoId, string $modeloId, ?array $responsavel): void
    {
        $modelo = $this->modelos->buscar($academiaId, $modeloId);
        if ($modelo === null) {
            throw new ContratoInvalido('Modelo de contrato não encontrado nesta academia.');
        }
        if ($this->buscar($academiaId, $alunoId) !== null) {
            throw new ContratoInvalido('O aluno já possui um contrato vinculado.');
        }
        DB::table('contratos_alunos')->insert([
            'uid' => (string) Str::uuid(), 'academia_id' => $academiaId, 'aluno_uid' => $alunoId,
            'modelo_nome' => $modelo['nome'], 'conteudo' => $modelo['conteudo'],
            'responsavel' => $responsavel === null ? null : json_encode($responsavel, JSON_THROW_ON_ERROR),
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }
}
