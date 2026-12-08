<?php

declare(strict_types=1);

namespace App\Http\Controllers\api\v1;

use App\Dominio\Aluno\Servicos\GraduacaoApplicationService;
use App\Dominio\Usuario\Application\UsuarioAutenticado;
use App\Http\Requests\RegistrarGraduacaoRequest;
use App\Http\Resources\GraduacaoResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use LogicException;

final readonly class GraduacaoController
{
    public function __construct(private GraduacaoApplicationService $graduacoes) {}

    public function index(Request $request, string $id): JsonResponse
    {
        $registros = $this->graduacoes->listar($this->academiaId($request), $id);
        abort_if($registros === null, 404, 'Aluno não encontrado.');

        return GraduacaoResource::collection($registros)->response();
    }

    public function store(RegistrarGraduacaoRequest $request, string $id): JsonResponse
    {
        $registro = $this->graduacoes->registrar($this->academiaId($request), $id, $request->inputDto());
        abort_if($registro === null, 404, 'Aluno não encontrado.');

        return response()->json(['data' => (new GraduacaoResource($registro))->resolve($request)], 201);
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
