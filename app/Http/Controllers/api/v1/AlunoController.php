<?php

namespace App\Http\Controllers\api\v1;

use App\Dominio\Aluno\DTOs\CadastrarAlunoInput;
use App\Dominio\Aluno\DTOs\AtualizarAlunoInput;
use App\Dominio\Aluno\Infraestrutura\AlunoRepositoryImpl;
use App\Dominio\Aluno\Infraestrutura\AlunoMapper;
use App\Dominio\Aluno\Servicos\AlunoApplicationService;
use App\Dominio\Aluno\Servicos\AlunoDomainService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;

class AlunoController extends Controller
{
    private AlunoApplicationService $alunoApplicationService;

    public function __construct()
    {
        $repository = new AlunoRepositoryImpl();
        $domainService = new AlunoDomainService($repository);
        $this->alunoApplicationService = new AlunoApplicationService($domainService);
    }

    /**
     * Listar todos os alunos com paginação
     * GET /api/v1/alunos
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $page = max(1, (int) $request->query('page', 1));
            $pageSize = max(1, min(500, (int) $request->query('pageSize', 10)));
            $filtro = $request->query('search');

            $resultado = $this->alunoApplicationService->listarAlunos($page, $pageSize, $filtro);

            return response()->json([
                'status' => 'success',
                'message' => 'Alunos listados com sucesso',
                'data' => $resultado['items'],
                'pagination' => [
                    'total' => $resultado['total'],
                    'page' => $resultado['page'],
                    'pageSize' => $resultado['pageSize'],
                    'totalPages' => ceil($resultado['total'] / $resultado['pageSize']),
                ]
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Erro ao listar alunos',
                'error' => $th->getMessage()
            ], 500);
        }
    }

    /**
     * Buscar um aluno específico por ID
     * GET /api/v1/alunos/{id}
     */
    public function show(string $id): JsonResponse
    {
        try {
            $aluno = $this->alunoApplicationService->buscarAlunoPorId($id);

            if (!$aluno) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Aluno não encontrado'
                ], 404);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Aluno encontrado',
                'data' => $aluno
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Erro ao buscar aluno',
                'error' => $th->getMessage()
            ], 500);
        }
    }

    /**
     * Criar um novo aluno
     * POST /api/v1/alunos
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $this->normalizar($request);
            $validado = $request->validate([
                'nomeCompleto' => 'required|string|max:255',
                'cpf' => 'required|string|unique:alunos,cpf',
                'dataNascimento' => 'required|date',
                'email' => 'required|email|unique:alunos,email',
                'telefone' => 'required|string',
                'cep' => 'nullable|string',
                'rua' => 'nullable|string',
                'numero' => 'nullable|string',
                'cidade' => 'nullable|string',
                'nomeEmergencia' => 'required|string',
                'telefoneEmergencia' => 'required|string',
                'plano' => 'required|in:mensal,trimestral,semestral',
                'nomeTurma' => 'required|string',
                'faixa' => 'required|in:white,yellow,orange,green,blue,purple,brown,black',
                'dataInicio' => 'required|date',
                'diaVencimento' => 'required|integer|min:1|max:31',
                'notasLesao' => 'nullable|string',
                'certificadoMedico' => 'boolean',
            ]);

            $dto = new CadastrarAlunoInput(
                nomeCompleto: $validado['nomeCompleto'],
                cpf: $validado['cpf'],
                dataNascimento: $validado['dataNascimento'],
                email: $validado['email'],
                telefone: $validado['telefone'],
                cep: $validado['cep'] ?? '',
                rua: $validado['rua'] ?? '',
                numero: $validado['numero'] ?? '',
                cidade: $validado['cidade'] ?? '',
                nomeEmergencia: $validado['nomeEmergencia'],
                telefoneEmergencia: $validado['telefoneEmergencia'],
                plano: $validado['plano'],
                nomeTurma: $validado['nomeTurma'],
                faixa: $validado['faixa'],
                dataInicio: $validado['dataInicio'],
                diaVencimento: $validado['diaVencimento'],
                notasLesao: $validado['notasLesao'] ?? '',
                certificadoMedico: $validado['certificadoMedico'] ?? false,
            );

            $resultado = $this->alunoApplicationService->cadastrarAluno($dto);

            return response()->json([
                'status' => 'success',
                'message' => 'Aluno criado com sucesso',
                'data' => $resultado
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Erro de validação',
                'errors' => $th->errors()
            ], 422);
        } catch (\DomainException $th) {
            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage()
            ], 422);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Erro ao criar aluno',
                'error' => $th->getMessage()
            ], 500);
        }
    }

    /**
     * Atualizar um aluno existente
     * PUT /api/v1/alunos/{id}
     */
    public function update(string $id, Request $request): JsonResponse
    {
        try {
            $atual = $this->alunoApplicationService->buscarAlunoPorId($id);
            if (!$atual) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Aluno não encontrado'
                ], 404);
            }

            $this->normalizar($request);
            $interno = \App\Models\Aluno::where('uid', $atual->id)->value('id') ?? $id;
            $validado = $request->validate([
                'nomeCompleto' => 'required|string|max:255',
                'dataNascimento' => 'required|date',
                'email' => 'required|email|unique:alunos,email,' . $interno,
                'telefone' => 'required|string',
                'cep' => 'nullable|string',
                'rua' => 'nullable|string',
                'numero' => 'nullable|string',
                'cidade' => 'nullable|string',
                'nomeEmergencia' => 'required|string',
                'telefoneEmergencia' => 'required|string',
                'plano' => 'required|in:mensal,trimestral,semestral',
                'nomeTurma' => 'required|string',
                'faixa' => 'required|in:white,yellow,orange,green,blue,purple,brown,black',
                'diaVencimento' => 'required|integer|min:1|max:31',
                'notasLesao' => 'nullable|string',
                'certificadoMedico' => 'boolean',
            ]);

            $dto = new AtualizarAlunoInput(
                nomeCompleto: $validado['nomeCompleto'],
                dataNascimento: $validado['dataNascimento'],
                email: $validado['email'],
                telefone: $validado['telefone'],
                cep: $validado['cep'] ?? '',
                rua: $validado['rua'] ?? '',
                numero: $validado['numero'] ?? '',
                cidade: $validado['cidade'] ?? '',
                nomeEmergencia: $validado['nomeEmergencia'],
                telefoneEmergencia: $validado['telefoneEmergencia'],
                plano: $validado['plano'],
                nomeTurma: $validado['nomeTurma'],
                faixa: $validado['faixa'],
                diaVencimento: $validado['diaVencimento'],
                notasLesao: $validado['notasLesao'] ?? '',
                certificadoMedico: $validado['certificadoMedico'] ?? false,
            );

            $resultado = $this->alunoApplicationService->atualizarAluno($id, $dto);

            return response()->json([
                'status' => 'success',
                'message' => 'Aluno atualizado com sucesso',
                'data' => $resultado
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Erro de validação',
                'errors' => $th->errors()
            ], 422);
        } catch (\DomainException $th) {
            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage()
            ], 422);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Erro ao atualizar aluno',
                'error' => $th->getMessage()
            ], 500);
        }
    }

    /**
     * Deletar um aluno
     * DELETE /api/v1/alunos/{id}
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $this->alunoApplicationService->deletarAluno($id);

            return response()->json([
                'status' => 'success',
                'message' => 'Aluno deletado com sucesso'
            ], 200);
        } catch (\DomainException $th) {
            return response()->json([
                'status' => 'error',
                'message' => $th->getMessage()
            ], 404);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Erro ao deletar aluno',
                'error' => $th->getMessage()
            ], 500);
        }
    }

    /**
     * Registrar um treinamento para um aluno
     * POST /api/v1/alunos/{id}/treinamento
     */
    public function registrarTreinamento(string $id, Request $request): JsonResponse
    {
        try {
            $validado = $request->validate([
                'data' => 'required|date',
            ]);

            $resultado = $this->alunoApplicationService->registrarTreinamento($id, $validado['data']);

            return response()->json([
                'status' => 'success',
                'message' => 'Treinamento registrado com sucesso',
                'data' => $resultado
            ], 200);
        } catch (\Illuminate\Validation\ValidationException $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Erro de validação',
                'errors' => $th->errors()
            ], 422);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Erro ao registrar treinamento',
                'error' => $th->getMessage()
            ], 500);
        }
    }

    private function normalizar(Request $request): void
    {
        $request->merge([
            'cpf' => preg_replace('/\D/', '', (string) $request->input('cpf', '')) ?? '',
            'telefone' => preg_replace('/\D/', '', (string) $request->input('telefone', '')) ?? '',
            'telefoneEmergencia' => preg_replace('/\D/', '', (string) $request->input('telefoneEmergencia', '')) ?? '',
            'cep' => preg_replace('/\D/', '', (string) $request->input('cep', '')) ?? '',
        ]);
    }
}
