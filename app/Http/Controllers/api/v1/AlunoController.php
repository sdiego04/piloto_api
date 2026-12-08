<?php

declare(strict_types=1);

namespace App\Http\Controllers\api\v1;

use App\Dominio\Aluno\Servicos\AlunoApplicationService;
use App\Dominio\Usuario\Application\UsuarioAutenticado;
use App\Http\Requests\ListarAlunosRequest;
use App\Http\Requests\SalvarAlunoRequest;
use App\Http\Resources\AlunoResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use LogicException;

final readonly class AlunoController
{
    public function __construct(private AlunoApplicationService $alunos) {}

    public function index(ListarAlunosRequest $request): JsonResponse
    {
        $pagina = (int) $request->validated('page', 1);
        $porPagina = (int) $request->validated('pageSize', 10);
        $resultado = $this->alunos->listar($this->academiaId($request), $pagina, $porPagina);

        return AlunoResource::collection($resultado['items'])->additional([
            'pagination' => [
                'total' => $resultado['total'],
                'page' => $pagina,
                'pageSize' => $porPagina,
                'totalPages' => (int) ceil($resultado['total'] / $porPagina),
            ],
        ])->response();
    }

    public function store(SalvarAlunoRequest $request): JsonResponse
    {
        return (new AlunoResource($this->alunos->cadastrar($this->academiaId($request), $request->inputDto())))
            ->response()->setStatusCode(201);
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $aluno = $this->alunos->buscar($this->academiaId($request), $id);
        abort_if($aluno === null, 404, 'Aluno não encontrado.');

        return (new AlunoResource($aluno))->response();
    }

    public function update(SalvarAlunoRequest $request, string $id): JsonResponse
    {
        $aluno = $this->alunos->atualizar($this->academiaId($request), $id, $request->inputDto());
        abort_if($aluno === null, 404, 'Aluno não encontrado.');

        return (new AlunoResource($aluno))->response();
    }

    public function destroy(Request $request, string $id): JsonResponse
    {
        abort_unless($this->alunos->excluir($this->academiaId($request), $id), 404, 'Aluno não encontrado.');

        return response()->json(['message' => 'Aluno excluído.']);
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
