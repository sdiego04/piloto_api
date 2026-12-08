<?php

declare(strict_types=1);

namespace App\Http\Controllers\Autenticacao;

use App\Dominio\Academia\Servicos\CadastrarAcademiaService;
use App\Dominio\Autenticacao\Servicos\AutenticacaoService;
use App\Http\Requests\CadastrarAcademiaRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\LogoutRequest;
use App\Http\Requests\RenovarSessaoRequest;
use App\Http\Resources\SessaoResource;
use Illuminate\Http\JsonResponse;

final readonly class ControladorAutenticacao
{
    public function __construct(
        private AutenticacaoService $autenticacao,
        private CadastrarAcademiaService $cadastro,
    ) {}

    public function registrar(CadastrarAcademiaRequest $request): JsonResponse
    {
        return (new SessaoResource($this->cadastro->executar($request->inputDto())))
            ->response()->setStatusCode(201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $dados = $request->validated();
        $sessao = $this->autenticacao->login($dados['email'], $dados['senha']);

        return $sessao === null
            ? response()->json(['erro' => 'E-mail ou senha incorretos.'], 401)
            : (new SessaoResource($sessao))->response();
    }

    public function renovar(RenovarSessaoRequest $request): JsonResponse
    {
        $sessao = $this->autenticacao->renovar($request->validated('refresh_token'));

        return $sessao === null
            ? response()->json(['erro' => 'Sessão inválida ou expirada.'], 401)
            : (new SessaoResource($sessao))->response();
    }

    public function logout(LogoutRequest $request): JsonResponse
    {
        return $this->autenticacao->logout($request->bearerToken(), $request->validated('refresh_token'))
            ? response()->json(['mensagem' => 'Sessão encerrada.'])
            : response()->json(['message' => 'Não autenticado.'], 401);
    }
}
