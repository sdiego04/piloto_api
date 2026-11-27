<?php

namespace App\Http\Controllers\Autenticacao;

use App\Http\Controllers\Controller;
use App\Dominio\Autenticacao\Contratos\RepositorioAutenticacao;
use App\Dominio\Autenticacao\Servicos\ServicoDominioCriarAutenticacao;
use App\Dominio\Autenticacao\Servicos\ServicoDominioLoginAutenticacao;
use App\Dominio\Autenticacao\DTOS\AutenticacaoDTO;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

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
     * Realizar login
     * POST /api/autenticacao/login
     */
    public function login(Request $request): JsonResponse
    {
        try {
            $validado = $request->validate([
                'usuarioId' => 'required|integer|exists:users,id',
                'senha' => 'required|string',
            ]);

            $servico = new ServicoDominioLoginAutenticacao($this->repositorio);
            $resultado = $servico->executar(
                $validado['usuarioId'],
                $validado['senha']
            );

            return response()->json([
                'mensagem' => 'Login realizado com sucesso',
                'dados' => [
                    'token' => $resultado['token'],
                    'dataExpiracao' => $resultado['dataExpiracao'],
                ],
            ], 200);
        } catch (\DomainException $e) {
            return response()->json([
                'erro' => $e->getMessage(),
            ], 401);
        } catch (\Throwable $e) {
            return response()->json([
                'erro' => 'Erro ao realizar login',
            ], 500);
        }
    }

    /**
     * Obter autenticação por ID
     * GET /api/autenticacao/{id}
     */
    public function obter(int $id): JsonResponse
    {
        try {
            $autenticacao = $this->repositorio->obterPorId($id);

            if (!$autenticacao) {
                return response()->json([
                    'erro' => 'Autenticação não encontrada',
                ], 404);
            }

            $dto = new AutenticacaoDTO(
                $autenticacao->getId(),
                $autenticacao->getUsuarioId(),
                $autenticacao->getToken()?->getValor(),
                $autenticacao->getToken()?->getDataExpiracao()->format('Y-m-d H:i:s'),
                $autenticacao->getDataCriacao()->format('Y-m-d H:i:s'),
                $autenticacao->getDataAtualizacao()->format('Y-m-d H:i:s'),
                $autenticacao->isAtivo()
            );

            return response()->json([
                'dados' => $dto->toArray(),
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'erro' => 'Erro ao obter autenticação',
            ], 500);
        }
    }

    /**
     * Obter autenticação por usuário
     * GET /api/autenticacao/usuario/{usuarioId}
     */
    public function obterPorUsuario(int $usuarioId): JsonResponse
    {
        try {
            $autenticacao = $this->repositorio->obterPorUsuarioId($usuarioId);

            if (!$autenticacao) {
                return response()->json([
                    'erro' => 'Autenticação não encontrada',
                ], 404);
            }

            $dto = new AutenticacaoDTO(
                $autenticacao->getId(),
                $autenticacao->getUsuarioId(),
                $autenticacao->getToken()?->getValor(),
                $autenticacao->getToken()?->getDataExpiracao()->format('Y-m-d H:i:s'),
                $autenticacao->getDataCriacao()->format('Y-m-d H:i:s'),
                $autenticacao->getDataAtualizacao()->format('Y-m-d H:i:s'),
                $autenticacao->isAtivo()
            );

            return response()->json([
                'dados' => $dto->toArray(),
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'erro' => 'Erro ao obter autenticação',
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
     * Listar todas as autenticações
     * GET /api/autenticacao?pagina=1&limite=10
     */
    public function listar(Request $request): JsonResponse
    {
        try {
            $pagina = $request->query('pagina', 1);
            $limite = $request->query('limite', 10);

            $autenticacoes = $this->repositorio->listar($pagina, $limite);
            $total = $this->repositorio->contar();

            $dtos = array_map(function ($autenticacao) {
                return new AutenticacaoDTO(
                    $autenticacao->getId(),
                    $autenticacao->getUsuarioId(),
                    $autenticacao->getToken()?->getValor(),
                    $autenticacao->getToken()?->getDataExpiracao()->format('Y-m-d H:i:s'),
                    $autenticacao->getDataCriacao()->format('Y-m-d H:i:s'),
                    $autenticacao->getDataAtualizacao()->format('Y-m-d H:i:s'),
                    $autenticacao->isAtivo()
                );
            }, $autenticacoes);

            return response()->json([
                'dados' => array_map(fn($dto) => $dto->toArray(), $dtos),
                'paginacao' => [
                    'pagina' => $pagina,
                    'limite' => $limite,
                    'total' => $total,
                    'totalPaginas' => ceil($total / $limite),
                ],
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'erro' => 'Erro ao listar autenticações',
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
