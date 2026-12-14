<?php

declare(strict_types=1);

namespace App\Http\Controllers\api\v1;

use App\Dominio\Aluno\Application\DTOS\AlunoDaTurma;
use App\Dominio\Turma\Servicos\TurmaApplicationService;
use App\Dominio\Usuario\Application\UsuarioAutenticado;
use App\Http\Requests\BuscarAlunosDaTurmaRequest;
use App\Http\Requests\ListarSemanaTurmasRequest;
use App\Http\Requests\RegistrarPresencaRequest;
use App\Http\Requests\SalvarTurmaRequest;
use App\Http\Resources\TurmaResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use LogicException;

final readonly class TurmaController
{
    public function __construct(private TurmaApplicationService $turmas) {}

    public function index(Request $request): JsonResponse
    {
        return TurmaResource::collection($this->turmas->listar($this->academiaId($request)))->response();
    }

    public function buscarAlunos(BuscarAlunosDaTurmaRequest $request): JsonResponse
    {
        $dados = $request->validated();
        $alunos = $this->turmas->buscarAlunos(
            $this->academiaId($request),
            $dados['nome'],
            $dados['turmaId'] ?? null,
        );

        return response()->json([
            'data' => array_map(
                static fn (AlunoDaTurma $aluno): array => ['id' => $aluno->id, 'name' => $aluno->nome],
                $alunos,
            ),
        ]);
    }

    public function alunos(Request $request, string $id): JsonResponse
    {
        $alunos = $this->turmas->alunosVinculados($this->academiaId($request), $id);
        abort_if($alunos === null, 404, 'Turma não encontrada.');

        return response()->json([
            'data' => array_map(
                static fn (AlunoDaTurma $aluno): array => ['id' => $aluno->id, 'name' => $aluno->nome],
                $alunos,
            ),
        ]);
    }

    public function store(SalvarTurmaRequest $request): JsonResponse
    {
        return (new TurmaResource($this->turmas->cadastrar(
            $this->academiaId($request),
            $request->inputDto(),
        )))->response()->setStatusCode(201);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $turma = $this->turmas->buscar($this->academiaId($request), $id);
        abort_if($turma === null, 404, 'Turma não encontrada.');

        return (new TurmaResource($turma))->response();
    }

    public function update(SalvarTurmaRequest $request, string $id): JsonResponse
    {
        $turma = $this->turmas->atualizar($this->academiaId($request), $id, $request->inputDto());
        abort_if($turma === null, 404, 'Turma não encontrada.');

        return (new TurmaResource($turma))->response();
    }

    public function destroy(Request $request, string $id): JsonResponse
    {
        abort_unless($this->turmas->excluir($this->academiaId($request), $id), 404, 'Turma não encontrada.');

        return response()->json(['message' => 'Turma excluída.']);
    }

    public function semana(ListarSemanaTurmasRequest $request): JsonResponse
    {
        return response()->json([
            'data' => $this->turmas->semana($this->academiaId($request), $request->inicioSemana()),
        ]);
    }

    public function presenca(RegistrarPresencaRequest $request, string $id): JsonResponse
    {
        $dados = $request->validated();
        $this->turmas->registrarPresenca(
            $this->academiaId($request),
            $id,
            $dados['data'],
            $dados['alunoId'],
            (bool) $dados['presente'],
        );

        return response()->json(['message' => 'Presença registrada.']);
    }

    private function academiaId(Request $request): int
    {
        $usuario = $request->attributes->get('usuarioAutenticado');
        if (! $usuario instanceof UsuarioAutenticado || $usuario->academiaId === null) {
            throw new LogicException('Usuário sem academia autenticada.');
        }

        return $usuario->academiaId;
    }
}
