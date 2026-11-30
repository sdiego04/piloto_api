<?php

namespace App\Http\Controllers\Autenticacao;

use App\Http\Controllers\Controller;
use App\Dominio\Autenticacao\Contratos\RepositorioAutenticacao;
use App\Dominio\Autenticacao\Servicos\ServicoDominioCriarAutenticacao;
use App\Dominio\Autenticacao\Servicos\ServicoDominioLoginAutenticacao;
use App\Dominio\Autenticacao\Servicos\ServicoDominioLogoutAutenticacao;
use App\Dominio\Autenticacao\Servicos\ServicoDominioRenovarAccessToken;
use App\Dominio\Autenticacao\DTOS\AutenticacaoDTO;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ControladorAutenticacao extends Controller
{
    public function __construct(
        private RepositorioAutenticacao $repositorio
    ) {}

    /**
     * Registrar novo usuário com autenticação
     * POST /api/autenticacao/registrar
     */
    public function registrar(Request $request): JsonResponse
    {
        try {
            $validado = $request->validate([
                'usuarioId' => 'required|integer|exists:users,id',
                'senha' => 'required|string|min:6',
            ]);

            $servico = new ServicoDominioCriarAutenticacao($this->repositorio);
            $autenticacao = $servico->executar(
                $validado['usuarioId'],
                $validado['senha']
            );

            return response()->json([
                'mensagem' => 'Autenticação criada com sucesso',
                'dados' => [
                    'id' => $autenticacao->getId(),
                    'usuarioId' => $autenticacao->getUsuarioId(),
                    'ativo' => $autenticacao->isAtivo(),
                ],
            ], 201);
        } catch (\DomainException $e) {
            return response()->json([
                'erro' => $e->getMessage(),
            ], 409);
        } catch (\Throwable $e) {
            return response()->json([
                'erro' => 'Erro ao registrar autenticação',
            ], 500);
        }
    }

    /**
     * Realizar login por e-mail
     * POST /api/v1/autenticacao/login
     */
    public function login(Request $request): JsonResponse
    {
        try {
            $validado = $request->validate([
                'email' => 'required|email',
                'senha' => 'required|string',
            ]);

            $usuario = DB::table('usuarios')->where('email', $validado['email'])->first();
            if (!$usuario || !Hash::check($validado['senha'], (string) $usuario->senha)) {
                return response()->json([
                    'erro' => 'Email ou senha incorretos',
                ], 401);
            }

            if (!$this->repositorio->obterPorUsuarioId($usuario->id)) {
                $criar = new ServicoDominioCriarAutenticacao($this->repositorio);
                $criar->executar($usuario->id, $validado['senha']);
            }

            $servico = new ServicoDominioLoginAutenticacao($this->repositorio);
            $resultado = $servico->executar($usuario->id, $validado['senha']);
            $nome = $usuario->nome ?: ($usuario->nome_fantasia ?: $usuario->email);

            return response()->json([
                'mensagem' => 'Login realizado com sucesso',
                'dados' => array_merge($resultado, [
                    'usuarioId' => $usuario->id,
                    'email' => $usuario->email,
                    'nome' => $nome,
                ]),
            ], 200);
        } catch (\DomainException $e) {
            $mensagem = $e->getMessage() === 'Autenticação não encontrada'
                ? 'Email ou senha incorretos'
                : $e->getMessage();

            return response()->json([
                'erro' => $mensagem,
            ], 401);
        } catch (\Throwable $e) {
            return response()->json([
                'erro' => 'Erro ao realizar login',
            ], 500);
        }
    }

    /**
     * Renovar access token com o refresh token do domínio
     * POST /api/v1/autenticacao/renovar
     */
    public function renovar(Request $request): JsonResponse
    {
        try {
            $validado = $request->validate([
                'refresh_token' => 'required|string',
            ]);

            $servico = new ServicoDominioRenovarAccessToken($this->repositorio);
            $resultado = $servico->executar($validado['refresh_token']);

            return response()->json([
                'mensagem' => 'Token renovado com sucesso',
                'dados' => $resultado,
            ], 200);
        } catch (\DomainException $e) {
            return response()->json([
                'erro' => $e->getMessage(),
            ], 401);
        } catch (\Throwable $e) {
            return response()->json([
                'erro' => 'Erro ao renovar token',
            ], 500);
        }
    }

    /**
     * Revogar refresh token
     * POST /api/v1/autenticacao/logout
     */
    public function logout(Request $request): JsonResponse
    {
        try {
            $validado = $request->validate([
                'usuarioId' => 'required|integer',
            ]);

            $servico = new ServicoDominioLogoutAutenticacao($this->repositorio);
            $servico->executar($validado['usuarioId']);

            return response()->json([
                'mensagem' => 'Logout realizado com sucesso',
            ], 200);
        } catch (\DomainException $e) {
            return response()->json([
                'erro' => $e->getMessage(),
            ], 401);
        } catch (\Throwable $e) {
            return response()->json([
                'erro' => 'Erro ao realizar logout',
            ], 500);
        }
    }


    /**
     * Alterar senha
     * PUT /api/autenticacao/{id}/senha
     */
    public function alterarSenha(int $id, Request $request): JsonResponse
    {
        try {
            $validado = $request->validate([
                'novaSenha' => 'required|string|min:6',
                'senhaAtual' => 'required|string',
            ]);

            $autenticacao = $this->repositorio->obterPorId($id);

            if (!$autenticacao) {
                return response()->json([
                    'erro' => 'Autenticação não encontrada',
                ], 404);
            }

            if (!$autenticacao->verificarSenha($validado['senhaAtual'])) {
                return response()->json([
                    'erro' => 'Senha atual incorreta',
                ], 401);
            }

            $autenticacao->alterarSenha($validado['novaSenha']);
            $this->repositorio->atualizar($autenticacao);

            return response()->json([
                'mensagem' => 'Senha alterada com sucesso',
            ], 200);
        } catch (\DomainException $e) {
            return response()->json([
                'erro' => $e->getMessage(),
            ], 400);
        } catch (\Throwable $e) {
            return response()->json([
                'erro' => 'Erro ao alterar senha',
            ], 500);
        }
    }

    /**
     * Desativar autenticação
     * PUT /api/autenticacao/{id}/desativar
     */
    public function desativar(int $id): JsonResponse
    {
        try {
            $autenticacao = $this->repositorio->obterPorId($id);

            if (!$autenticacao) {
                return response()->json([
                    'erro' => 'Autenticação não encontrada',
                ], 404);
            }

            $autenticacao->desativar();
            $this->repositorio->atualizar($autenticacao);

            return response()->json([
                'mensagem' => 'Autenticação desativada com sucesso',
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'erro' => 'Erro ao desativar autenticação',
            ], 500);
        }
    }

    /**
     * Ativar autenticação
     * PUT /api/autenticacao/{id}/ativar
     */
    public function ativar(int $id): JsonResponse
    {
        try {
            $autenticacao = $this->repositorio->obterPorId($id);

            if (!$autenticacao) {
                return response()->json([
                    'erro' => 'Autenticação não encontrada',
                ], 404);
            }

            $autenticacao->ativar();
            $this->repositorio->atualizar($autenticacao);

            return response()->json([
                'mensagem' => 'Autenticação ativada com sucesso',
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'erro' => 'Erro ao ativar autenticação',
            ], 500);
        }
    }
    /**
     * Deletar autenticação
     * DELETE /api/autenticacao/{id}
     */
    public function deletar(int $id): JsonResponse
    {
        try {
            $autenticacao = $this->repositorio->obterPorId($id);

            if (!$autenticacao) {
                return response()->json([
                    'erro' => 'Autenticação não encontrada',
                ], 404);
            }

            $this->repositorio->deletar($id);

            return response()->json([
                'mensagem' => 'Autenticação deletada com sucesso',
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'erro' => 'Erro ao deletar autenticação',
            ], 500);
        }
    }
}
