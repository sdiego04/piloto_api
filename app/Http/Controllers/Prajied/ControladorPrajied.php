<?php

namespace App\Http\Controllers\Prajied;

use App\Dominio\Prajied\Contratos\RepositorioExameGraduacao;
use App\Dominio\Prajied\Contratos\RepositorioPrajied;
use App\Dominio\Prajied\DTOS\ExameGraduacaoDTO;
use App\Dominio\Prajied\DTOS\PrajiedDTO;
use App\Dominio\Prajied\Servicos\ServicoDominioAgendarExame;
use App\Dominio\Prajied\Servicos\ServicoDominioCriarPrajied;
use App\Dominio\Prajied\Servicos\ServicoDominioMoverPrajied;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ControladorPrajied extends Controller
{
    public function __construct(
        private RepositorioPrajied $repositorioPrajied,
        private RepositorioExameGraduacao $repositorioExame
    ) {}

    /**
     * Obter todas as prajied (linha de graduação)
     * GET /api/prajied
     */
    public function listarPrajied(): JsonResponse
    {
        try {
            $prajied = $this->repositorioPrajied->obterTodos();

            $dtos = array_map(function ($prajiedObj) {
                return new PrajiedDTO(
                    $prajiedObj->getId(),
                    $prajiedObj->getNome()->getNome(),
                    $prajiedObj->getCor()->getHex(),
                    $prajiedObj->getCorSecundaria()?->getHex(),
                    $prajiedObj->getPosicao()->getOrdem(),
                    $prajiedObj->getTotalAlunos(),
                    $prajiedObj->getDataCriacao()->format('Y-m-d H:i:s'),
                    $prajiedObj->getDataAtualizacao()->format('Y-m-d H:i:s'),
                    $prajiedObj->isAtivo()
                );
            }, $prajied);

            return response()->json([
                'dados' => array_map(fn($dto) => $dto->toArray(), $dtos),
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'erro' => 'Erro ao listar prajied',
            ], 500);
        }
    }

    /**
     * Obter prajied por ID
     * GET /api/prajied/{id}
     */
    public function obterPrajied(int $id): JsonResponse
    {
        try {
            $prajied = $this->repositorioPrajied->obterPorId($id);

            if (!$prajied) {
                return response()->json([
                    'erro' => 'Prajied não encontrada',
                ], 404);
            }

            $dto = new PrajiedDTO(
                $prajied->getId(),
                $prajied->getNome()->getNome(),
                $prajied->getCor()->getHex(),
                $prajied->getCorSecundaria()?->getHex(),
                $prajied->getPosicao()->getOrdem(),
                $prajied->getTotalAlunos(),
                $prajied->getDataCriacao()->format('Y-m-d H:i:s'),
                $prajied->getDataAtualizacao()->format('Y-m-d H:i:s'),
                $prajied->isAtivo()
            );

            return response()->json([
                'dados' => $dto->toArray(),
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'erro' => 'Erro ao obter prajied',
            ], 500);
        }
    }

    /**
     * Criar nova prajied
     * POST /api/prajied
     */
    public function criarPrajied(Request $request): JsonResponse
    {
        try {
            $validado = $request->validate([
                'nome' => 'required|string|max:100',
                'cor' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
                'corSecundaria' => 'nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
            ]);

            $servico = new ServicoDominioCriarPrajied($this->repositorioPrajied);
            $prajied = $servico->executar(
                $validado['nome'],
                $validado['cor'],
                $validado['corSecundaria'] ?? null
            );

            $dto = new PrajiedDTO(
                $prajied->getId(),
                $prajied->getNome()->getNome(),
                $prajied->getCor()->getHex(),
                $prajied->getCorSecundaria()?->getHex(),
                $prajied->getPosicao()->getOrdem(),
                $prajied->getTotalAlunos(),
                $prajied->getDataCriacao()->format('Y-m-d H:i:s'),
                $prajied->getDataAtualizacao()->format('Y-m-d H:i:s'),
                $prajied->isAtivo()
            );

            return response()->json([
                'mensagem' => 'Prajied criada com sucesso',
                'dados' => $dto->toArray(),
            ], 201);
        } catch (\DomainException $e) {
            return response()->json([
                'erro' => $e->getMessage(),
            ], 409);
        } catch (\Throwable $e) {
            return response()->json([
                'erro' => 'Erro ao criar prajied',
            ], 500);
        }
    }

    /**
     * Mover prajied na sequência
     * PUT /api/prajied/{id}/mover
     */
    public function moverPrajied(int $id, Request $request): JsonResponse
    {
        try {
            $validado = $request->validate([
                'direcao' => 'required|in:-1,1',
            ]);

            $servico = new ServicoDominioMoverPrajied($this->repositorioPrajied);
            $servico->executar($id, (int) $validado['direcao']);

            $prajied = $this->repositorioPrajied->obterPorId($id);

            if (!$prajied) {
                return response()->json([
                    'erro' => 'Prajied não encontrada após movimento',
                ], 404);
            }

            $dto = new PrajiedDTO(
                $prajied->getId(),
                $prajied->getNome()->getNome(),
                $prajied->getCor()->getHex(),
                $prajied->getCorSecundaria()?->getHex(),
                $prajied->getPosicao()->getOrdem(),
                $prajied->getTotalAlunos(),
                $prajied->getDataCriacao()->format('Y-m-d H:i:s'),
                $prajied->getDataAtualizacao()->format('Y-m-d H:i:s'),
                $prajied->isAtivo()
            );

            return response()->json([
                'mensagem' => 'Prajied movida com sucesso',
                'dados' => $dto->toArray(),
            ], 200);
        } catch (\DomainException $e) {
            return response()->json([
                'erro' => $e->getMessage(),
            ], 400);
        } catch (\Throwable $e) {
            return response()->json([
                'erro' => 'Erro ao mover prajied',
            ], 500);
        }
    }

    /**
     * Deletar prajied
     * DELETE /api/prajied/{id}
     */
    public function deletarPrajied(int $id): JsonResponse
    {
        try {
            $prajied = $this->repositorioPrajied->obterPorId($id);

            if (!$prajied) {
                return response()->json([
                    'erro' => 'Prajied não encontrada',
                ], 404);
            }

            $this->repositorioPrajied->deletar($id);

            return response()->json([
                'mensagem' => 'Prajied deletada com sucesso',
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'erro' => 'Erro ao deletar prajied',
            ], 500);
        }
    }

    /**
     * Obter próximos exames
     * GET /api/prajied/exames/proximos
     */
    public function obterProximosExames(): JsonResponse
    {
        try {
            $exames = $this->repositorioExame->obterProximos();

            $dtos = array_map(function ($exame) {
                return new ExameGraduacaoDTO(
                    $exame->getId(),
                    $exame->getAlunoId(),
                    $exame->getPrajiedAtualId(),
                    $exame->getPrajiedProximaId(),
                    $exame->getDataExame()->format('Y-m-d'),
                    $exame->getHoraExame(),
                    $exame->getStatus(),
                    $exame->getDataCriacao()->format('Y-m-d H:i:s'),
                    $exame->getDataAtualizacao()->format('Y-m-d H:i:s')
                );
            }, $exames);

            return response()->json([
                'dados' => array_map(fn($dto) => $dto->toArray(), $dtos),
                'total' => count($dtos),
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'erro' => 'Erro ao listar próximos exames',
            ], 500);
        }
    }

    /**
     * Agendar novo exame
     * POST /api/prajied/exames
     */
    public function agendarExame(Request $request): JsonResponse
    {
        try {
            $validado = $request->validate([
                'alunoId' => 'required|integer|exists:users,id',
                'prajiedAtualId' => 'required|integer|exists:prajied,id',
                'prajiedProximaId' => 'required|integer|exists:prajied,id',
                'dataExame' => 'required|date|date_format:Y-m-d',
                'horaExame' => 'required|date_format:H:i',
            ]);

            $servico = new ServicoDominioAgendarExame(
                $this->repositorioPrajied,
                $this->repositorioExame
            );

            $exame = $servico->executar(
                $validado['alunoId'],
                $validado['prajiedAtualId'],
                $validado['prajiedProximaId'],
                $validado['dataExame'],
                $validado['horaExame']
            );

            $dto = new ExameGraduacaoDTO(
                $exame->getId(),
                $exame->getAlunoId(),
                $exame->getPrajiedAtualId(),
                $exame->getPrajiedProximaId(),
                $exame->getDataExame()->format('Y-m-d'),
                $exame->getHoraExame(),
                $exame->getStatus(),
                $exame->getDataCriacao()->format('Y-m-d H:i:s'),
                $exame->getDataAtualizacao()->format('Y-m-d H:i:s')
            );

            return response()->json([
                'mensagem' => 'Exame agendado com sucesso',
                'dados' => $dto->toArray(),
            ], 201);
        } catch (\DomainException $e) {
            return response()->json([
                'erro' => $e->getMessage(),
            ], 409);
        } catch (\Throwable $e) {
            return response()->json([
                'erro' => 'Erro ao agendar exame',
            ], 500);
        }
    }

    /**
     * Obter exame por ID
     * GET /api/prajied/exames/{id}
     */
    public function obterExame(int $id): JsonResponse
    {
        try {
            $exame = $this->repositorioExame->obterPorId($id);

            if (!$exame) {
                return response()->json([
                    'erro' => 'Exame não encontrado',
                ], 404);
            }

            $dto = new ExameGraduacaoDTO(
                $exame->getId(),
                $exame->getAlunoId(),
                $exame->getPrajiedAtualId(),
                $exame->getPrajiedProximaId(),
                $exame->getDataExame()->format('Y-m-d'),
                $exame->getHoraExame(),
                $exame->getStatus(),
                $exame->getDataCriacao()->format('Y-m-d H:i:s'),
                $exame->getDataAtualizacao()->format('Y-m-d H:i:s')
            );

            return response()->json([
                'dados' => $dto->toArray(),
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'erro' => 'Erro ao obter exame',
            ], 500);
        }
    }

    /**
     * Atualizar status do exame
     * PUT /api/prajied/exames/{id}/status
     */
    public function atualizarStatusExame(int $id, Request $request): JsonResponse
    {
        try {
            $validado = $request->validate([
                'status' => 'required|in:realizado,reprovado,cancelado',
            ]);

            $exame = $this->repositorioExame->obterPorId($id);

            if (!$exame) {
                return response()->json([
                    'erro' => 'Exame não encontrado',
                ], 404);
            }

            match ($validado['status']) {
                'realizado' => $exame->marcarRealizado(),
                'reprovado' => $exame->marcarReprovado(),
                'cancelado' => $exame->marcarCancelado(),
            };

            $this->repositorioExame->atualizar($exame);

            $dto = new ExameGraduacaoDTO(
                $exame->getId(),
                $exame->getAlunoId(),
                $exame->getPrajiedAtualId(),
                $exame->getPrajiedProximaId(),
                $exame->getDataExame()->format('Y-m-d'),
                $exame->getHoraExame(),
                $exame->getStatus(),
                $exame->getDataCriacao()->format('Y-m-d H:i:s'),
                $exame->getDataAtualizacao()->format('Y-m-d H:i:s')
            );

            return response()->json([
                'mensagem' => 'Status do exame atualizado com sucesso',
                'dados' => $dto->toArray(),
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'erro' => 'Erro ao atualizar status do exame',
            ], 500);
        }
    }

    /**
     * Deletar exame
     * DELETE /api/prajied/exames/{id}
     */
    public function deletarExame(int $id): JsonResponse
    {
        try {
            $exame = $this->repositorioExame->obterPorId($id);

            if (!$exame) {
                return response()->json([
                    'erro' => 'Exame não encontrado',
                ], 404);
            }

            $this->repositorioExame->deletar($id);

            return response()->json([
                'mensagem' => 'Exame deletado com sucesso',
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'erro' => 'Erro ao deletar exame',
            ], 500);
        }
    }
}
