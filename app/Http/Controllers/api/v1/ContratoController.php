<?php

declare(strict_types=1);

namespace App\Http\Controllers\api\v1;

use App\Dominio\Aluno\Servicos\AlunoApplicationService;
use App\Dominio\Contrato\Application\ContratosAluno;
use App\Dominio\Contrato\Servicos\ModelosContratoService;
use App\Dominio\Usuario\Application\UsuarioAutenticado;
use App\Http\Requests\SalvarModeloContratoRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use LogicException;

final readonly class ContratoController
{
    public function __construct(
        private ModelosContratoService $modelos,
        private ContratosAluno $contratos,
        private AlunoApplicationService $alunos,
    ) {}

    public function index(Request $request): JsonResponse
    {
        return response()->json(['data' => $this->modelos->listar($this->academiaId($request))]);
    }

    public function store(SalvarModeloContratoRequest $request): JsonResponse
    {
        $dados = $request->validated();

        return response()->json(['data' => $this->modelos->criar($this->academiaId($request), trim($dados['nome']), trim($dados['conteudo']))], 201);
    }

    public function update(SalvarModeloContratoRequest $request, string $id): JsonResponse
    {
        $dados = $request->validated();
        $modelo = $this->modelos->atualizar($this->academiaId($request), $id, trim($dados['nome']), trim($dados['conteudo']));
        abort_if($modelo === null, 404, 'Modelo de contrato não encontrado.');

        return response()->json(['data' => $modelo]);
    }

    public function destroy(Request $request, string $id): JsonResponse
    {
        abort_unless($this->modelos->excluir($this->academiaId($request), $id), 404, 'Modelo de contrato não encontrado.');

        return response()->json(['message' => 'Modelo excluído.']);
    }

    public function contratoAluno(Request $request, string $id): JsonResponse
    {
        $academiaId = $this->academiaId($request);
        abort_if($this->alunos->buscar($academiaId, $id) === null, 404, 'Aluno não encontrado.');

        return response()->json(['data' => $this->contratos->buscar($academiaId, $id)]);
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
