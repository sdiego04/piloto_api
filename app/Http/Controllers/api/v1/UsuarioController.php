<?php

namespace App\Http\Controllers\api\v1;

use App\Dominio\Usuario\DTOs\CadastrarPessoaFisicaInput;
use App\Dominio\Usuario\Infraestrutura\UsuarioMapper;
use App\Dominio\Usuario\Infraestrutura\UsuarioRepository;
use App\Dominio\Usuario\Servicos\UsuarioApplicationService;
use App\Dominio\Usuario\Servicos\UsuarioDomainService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class UsuarioController extends Controller
{
    private UsuarioApplicationService $usuarioApplicationService;
    public function __construct(
    ) {
        $service = new UsuarioApplicationService(new UsuarioDomainService(new  UsuarioRepository()));
        $this->usuarioApplicationService = $service;
    }

    public function index($id)
    {
        try {
            $usuario = $this->usuarioApplicationService->buscarUsuarioPorId($id);
            if (!$usuario) {
                return response()->json(['error' => 'Usuário não encontrado'], 204);
            }
            return response()->json([
                'status'  => 'success',
                'message' => 'Usuário encontrado',
                'data'    => $usuario
            ], 200);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }
    
    
    public function store(Request $request)
    {

        // Envia o DTO para o Serviço de Aplicação
        $this->usuarioApplicationService->cadastrarUsuarioFisico($dto);
        
        return response()->json(['message' => 'Criado com sucesso'], 201);
    }
    
}