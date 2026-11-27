<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class Login extends Controller
{
    /**
     * Realizar login e obter token de autenticação
     * POST /api/v1/login
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function login(Request $request): JsonResponse
    {
        try {
            $validado = $request->validate([
                'email' => 'required|email',
                'password' => 'required|string|min:6',
            ], [
                'email.required' => 'Email é obrigatório',
                'email.email' => 'Email inválido',
                'password.required' => 'Senha é obrigatória',
                'password.min' => 'Senha deve ter no mínimo 6 caracteres',
            ]);

            $usuario = User::where('email', $validado['email'])->first();

            if (!$usuario || !Hash::check($validado['password'], $usuario->password)) {
                return response()->json([
                    'sucesso' => false,
                    'mensagem' => 'Email ou senha incorretos',
                ], 401);
            }

            if ($usuario->email_verified_at === null) {
                return response()->json([
                    'sucesso' => false,
                    'mensagem' => 'Email não verificado. Verifique sua caixa de entrada.',
                ], 403);
            }

            $token = $usuario->createToken('api-token', ['*'], now()->addHours(24))->plainTextToken;

            return response()->json([
                'sucesso' => true,
                'mensagem' => 'Login realizado com sucesso',
                'dados' => [
                    'usuario' => [
                        'id' => $usuario->id,
                        'nome' => $usuario->name,
                        'email' => $usuario->email,
                    ],
                    'token' => $token,
                    'tipo_token' => 'Bearer',
                    'expira_em' => now()->addHours(24)->toIso8601String(),
                ],
            ], 200);
        } catch (ValidationException $e) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Validação falhou',
                'erros' => $e->errors(),
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Erro ao realizar login',
                'erro_detalhes' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Logout e revogar token
     * POST /api/v1/logout
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function logout(Request $request): JsonResponse
    {
        try {
            $usuario = $request->user();

            if (!$usuario) {
                return response()->json([
                    'sucesso' => false,
                    'mensagem' => 'Usuário não autenticado',
                ], 401);
            }

            $usuario->currentAccessToken()->delete();

            return response()->json([
                'sucesso' => true,
                'mensagem' => 'Logout realizado com sucesso',
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Erro ao realizar logout',
                'erro_detalhes' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Obter usuário autenticado
     * GET /api/v1/me
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function me(Request $request): JsonResponse
    {
        try {
            $usuario = $request->user();

            if (!$usuario) {
                return response()->json([
                    'sucesso' => false,
                    'mensagem' => 'Usuário não autenticado',
                ], 401);
            }

            return response()->json([
                'sucesso' => true,
                'mensagem' => 'Usuário autenticado recuperado com sucesso',
                'dados' => [
                    'id' => $usuario->id,
                    'nome' => $usuario->name,
                    'email' => $usuario->email,
                    'email_verificado_em' => $usuario->email_verified_at,
                    'criado_em' => $usuario->created_at,
                ],
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Erro ao recuperar usuário',
                'erro_detalhes' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Solicitar recuperação de senha
     * POST /api/v1/recuperar-senha
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function solicitarRecuperacaoSenha(Request $request): JsonResponse
    {
        try {
            $validado = $request->validate([
                'email' => 'required|email|exists:users,email',
            ], [
                'email.required' => 'Email é obrigatório',
                'email.email' => 'Email inválido',
                'email.exists' => 'Email não encontrado em nosso sistema',
            ]);

            $usuario = User::where('email', $validado['email'])->first();

            $token = Str::random(64);

            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $usuario->email],
                [
                    'token' => Hash::make($token),
                    'created_at' => now(),
                ]
            );

            $link_recuperacao = url(
                config('app.frontend_url') . "/recuperar-senha?email=" .
                urlencode($usuario->email) . "&token=" . $token
            );

            info("Link de recuperação: " . $link_recuperacao);

            return response()->json([
                'sucesso' => true,
                'mensagem' => 'Email de recuperação enviado com sucesso',
                'dados' => config('app.debug') ? [
                    'link_recuperacao' => $link_recuperacao,
                ] : [],
            ], 200);
        } catch (ValidationException $e) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Validação falhou',
                'erros' => $e->errors(),
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Erro ao solicitar recuperação de senha',
                'erro_detalhes' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Validar token de recuperação de senha
     * POST /api/v1/validar-token-recuperacao
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function validarTokenRecuperacao(Request $request): JsonResponse
    {
        try {
            $validado = $request->validate([
                'email' => 'required|email|exists:users,email',
                'token' => 'required|string',
            ], [
                'email.required' => 'Email é obrigatório',
                'email.email' => 'Email inválido',
                'email.exists' => 'Email não encontrado em nosso sistema',
                'token.required' => 'Token é obrigatório',
            ]);

            $tokenRecord = DB::table('password_reset_tokens')
                ->where('email', $validado['email'])
                ->first();

            if (!$tokenRecord) {
                return response()->json([
                    'sucesso' => false,
                    'mensagem' => 'Token inválido ou expirado',
                ], 410);
            }

            if (!Hash::check($validado['token'], $tokenRecord->token)) {
                return response()->json([
                    'sucesso' => false,
                    'mensagem' => 'Token inválido',
                ], 401);
            }

            if (abs(now()->diffInMinutes($tokenRecord->created_at)) > 60) {
                DB::table('password_reset_tokens')->where('email', $validado['email'])->delete();

                return response()->json([
                    'sucesso' => false,
                    'mensagem' => 'Token expirado. Solicite um novo.',
                ], 410);
            }

            return response()->json([
                'sucesso' => true,
                'mensagem' => 'Token válido',
                'dados' => [
                    'email' => $validado['email'],
                ],
            ], 200);
        } catch (ValidationException $e) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Validação falhou',
                'erros' => $e->errors(),
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Erro ao validar token',
                'erro_detalhes' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Redefinir senha com token
     * POST /api/v1/redefinir-senha
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function redefinirSenha(Request $request): JsonResponse
    {
        try {
            $validado = $request->validate([
                'email' => 'required|email|exists:users,email',
                'token' => 'required|string',
                'senha' => 'required|string|min:8|confirmed',
                'senha_confirmation' => 'required',
            ], [
                'email.required' => 'Email é obrigatório',
                'email.email' => 'Email inválido',
                'email.exists' => 'Email não encontrado em nosso sistema',
                'token.required' => 'Token é obrigatório',
                'senha.required' => 'Senha é obrigatória',
                'senha.min' => 'Senha deve ter no mínimo 8 caracteres',
                'senha.confirmed' => 'As senhas não correspondem',
                'senha_confirmation.required' => 'Confirmação de senha é obrigatória',
            ]);

            $tokenRecord = DB::table('password_reset_tokens')
                ->where('email', $validado['email'])
                ->first();

            if (!$tokenRecord) {
                return response()->json([
                    'sucesso' => false,
                    'mensagem' => 'Token inválido ou expirado',
                ], 410);
            }

            if (!Hash::check($validado['token'], $tokenRecord->token)) {
                return response()->json([
                    'sucesso' => false,
                    'mensagem' => 'Token inválido',
                ], 401);
            }

            if (abs(now()->diffInMinutes($tokenRecord->created_at)) > 60) {
                DB::table('password_reset_tokens')->where('email', $validado['email'])->delete();

                return response()->json([
                    'sucesso' => false,
                    'mensagem' => 'Token expirado. Solicite um novo.',
                ], 410);
            }

            $usuario = User::where('email', $validado['email'])->first();
            $usuario->password = Hash::make($validado['senha']);
            $usuario->save();

            DB::table('password_reset_tokens')->where('email', $validado['email'])->delete();

            $usuario->tokens()->delete();

            return response()->json([
                'sucesso' => true,
                'mensagem' => 'Senha redefinida com sucesso',
            ], 200);
        } catch (ValidationException $e) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Validação falhou',
                'erros' => $e->errors(),
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Erro ao redefinir senha',
                'erro_detalhes' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Alterar senha (usuário autenticado)
     * POST /api/v1/alterar-senha
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function alterarSenha(Request $request): JsonResponse
    {
        try {
            $usuario = $request->user();

            if (!$usuario) {
                return response()->json([
                    'sucesso' => false,
                    'mensagem' => 'Usuário não autenticado',
                ], 401);
            }

            $validado = $request->validate([
                'senha_atual' => 'required|string',
                'senha_nova' => 'required|string|min:8|confirmed',
                'senha_nova_confirmation' => 'required',
            ], [
                'senha_atual.required' => 'Senha atual é obrigatória',
                'senha_nova.required' => 'Nova senha é obrigatória',
                'senha_nova.min' => 'Nova senha deve ter no mínimo 8 caracteres',
                'senha_nova.confirmed' => 'As senhas não correspondem',
                'senha_nova_confirmation.required' => 'Confirmação de senha é obrigatória',
            ]);

            if (!Hash::check($validado['senha_atual'], $usuario->password)) {
                return response()->json([
                    'sucesso' => false,
                    'mensagem' => 'Senha atual está incorreta',
                ], 401);
            }

            if ($validado['senha_atual'] === $validado['senha_nova']) {
                return response()->json([
                    'sucesso' => false,
                    'mensagem' => 'Nova senha não pode ser igual à senha atual',
                ], 400);
            }

            $usuario->password = Hash::make($validado['senha_nova']);
            $usuario->save();

            return response()->json([
                'sucesso' => true,
                'mensagem' => 'Senha alterada com sucesso',
            ], 200);
        } catch (ValidationException $e) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Validação falhou',
                'erros' => $e->errors(),
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Erro ao alterar senha',
                'erro_detalhes' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Renovar token de autenticação
     * POST /api/v1/renovar-token
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function renovarToken(Request $request): JsonResponse
    {
        try {
            $usuario = $request->user();

            if (!$usuario) {
                return response()->json([
                    'sucesso' => false,
                    'mensagem' => 'Usuário não autenticado',
                ], 401);
            }

            $usuario->currentAccessToken()->delete();

            $novoToken = $usuario->createToken('api-token', ['*'], now()->addHours(24))->plainTextToken;

            return response()->json([
                'sucesso' => true,
                'mensagem' => 'Token renovado com sucesso',
                'dados' => [
                    'token' => $novoToken,
                    'tipo_token' => 'Bearer',
                    'expira_em' => now()->addHours(24)->toIso8601String(),
                ],
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Erro ao renovar token',
                'erro_detalhes' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Revogar todos os tokens (logout de todos os dispositivos)
     * POST /api/v1/revogar-todos-tokens
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function revogarTodosTokens(Request $request): JsonResponse
    {
        try {
            $usuario = $request->user();

            if (!$usuario) {
                return response()->json([
                    'sucesso' => false,
                    'mensagem' => 'Usuário não autenticado',
                ], 401);
            }

            $usuario->tokens()->delete();

            return response()->json([
                'sucesso' => true,
                'mensagem' => 'Todos os tokens foram revogados com sucesso',
            ], 200);
        } catch (\Throwable $e) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Erro ao revogar tokens',
                'erro_detalhes' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}
