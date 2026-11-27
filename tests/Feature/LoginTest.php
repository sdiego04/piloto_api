<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->artisan('migrate');
    }

    public function test_login_com_credenciais_validas()
    {
        $usuario = User::factory()->create([
            'email' => 'teste@exemplo.com',
            'password' => Hash::make('senha123456'),
            'email_verified_at' => now(),
        ]);

        $response = $this->postJson('/api/v1/login', [
            'email' => 'teste@exemplo.com',
            'password' => 'senha123456',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'sucesso' => true,
                'mensagem' => 'Login realizado com sucesso',
            ])
            ->assertJsonStructure([
                'dados' => [
                    'usuario' => ['id', 'nome', 'email'],
                    'token',
                    'tipo_token',
                    'expira_em',
                ]
            ]);

        $this->assertNotNull($response->json('dados.token'));
    }

    public function test_login_com_email_incorreto()
    {
        $response = $this->postJson('/api/v1/login', [
            'email' => 'naoexiste@exemplo.com',
            'password' => 'senha123456',
        ]);

        $response->assertStatus(401)
            ->assertJson([
                'sucesso' => false,
                'mensagem' => 'Email ou senha incorretos',
            ]);
    }

    public function test_login_com_senha_incorreta()
    {
        User::factory()->create([
            'email' => 'teste@exemplo.com',
            'password' => Hash::make('senha_correta'),
            'email_verified_at' => now(),
        ]);

        $response = $this->postJson('/api/v1/login', [
            'email' => 'teste@exemplo.com',
            'password' => 'senha_errada',
        ]);

        $response->assertStatus(401)
            ->assertJson([
                'sucesso' => false,
                'mensagem' => 'Email ou senha incorretos',
            ]);
    }

    public function test_login_com_email_nao_verificado()
    {
        User::factory()->create([
            'email' => 'teste@exemplo.com',
            'password' => Hash::make('senha123456'),
            'email_verified_at' => null,
        ]);

        $response = $this->postJson('/api/v1/login', [
            'email' => 'teste@exemplo.com',
            'password' => 'senha123456',
        ]);

        $response->assertStatus(403)
            ->assertJson([
                'sucesso' => false,
                'mensagem' => 'Email não verificado. Verifique sua caixa de entrada.',
            ]);
    }

    public function test_login_sem_email()
    {
        $response = $this->postJson('/api/v1/login', [
            'password' => 'senha123456',
        ]);

        $response->assertStatus(422)
            ->assertJson(['sucesso' => false]);
    }

    public function test_login_sem_senha()
    {
        $response = $this->postJson('/api/v1/login', [
            'email' => 'teste@exemplo.com',
        ]);

        $response->assertStatus(422)
            ->assertJson(['sucesso' => false]);
    }

    public function test_me_usuario_autenticado()
    {
        $usuario = User::factory()->create([
            'email' => 'teste@exemplo.com',
            'email_verified_at' => now(),
        ]);

        $token = $usuario->createToken('api-token')->plainTextToken;

        $response = $this->getJson('/api/v1/me', [
            'Authorization' => "Bearer {$token}",
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'sucesso' => true,
                'dados' => [
                    'id' => $usuario->id,
                    'email' => 'teste@exemplo.com',
                ]
            ]);
    }

    public function test_me_sem_autenticacao()
    {
        $response = $this->getJson('/api/v1/me');

        $response->assertStatus(401);
    }

    public function test_logout()
    {
        $usuario = User::factory()->create();
        $token = $usuario->createToken('api-token')->plainTextToken;

        $response = $this->postJson('/api/v1/logout', [], [
            'Authorization' => "Bearer {$token}",
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'sucesso' => true,
                'mensagem' => 'Logout realizado com sucesso',
            ]);
    }

    public function test_recuperar_senha()
    {
        $usuario = User::factory()->create([
            'email' => 'teste@exemplo.com',
        ]);

        $response = $this->postJson('/api/v1/recuperar-senha', [
            'email' => 'teste@exemplo.com',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'sucesso' => true,
                'mensagem' => 'Email de recuperação enviado com sucesso',
            ]);

        // Verificar se token foi criado no banco
        $this->assertNotNull(
            DB::table('password_reset_tokens')
                ->where('email', 'teste@exemplo.com')
                ->first()
        );
    }

    public function test_recuperar_senha_email_nao_existe()
    {
        $response = $this->postJson('/api/v1/recuperar-senha', [
            'email' => 'naoexiste@exemplo.com',
        ]);

        $response->assertStatus(422);
    }

    public function test_validar_token_recuperacao()
    {
        $usuario = User::factory()->create([
            'email' => 'teste@exemplo.com',
        ]);

        $tokenPlaintext = 'token_teste_123456';
        DB::table('password_reset_tokens')->insert([
            'email' => 'teste@exemplo.com',
            'token' => Hash::make($tokenPlaintext),
            'created_at' => now(),
        ]);

        $response = $this->postJson('/api/v1/validar-token-recuperacao', [
            'email' => 'teste@exemplo.com',
            'token' => $tokenPlaintext,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'sucesso' => true,
                'mensagem' => 'Token válido',
            ]);
    }

    public function test_validar_token_recuperacao_invalido()
    {
        User::factory()->create([
            'email' => 'teste@exemplo.com',
        ]);

        DB::table('password_reset_tokens')->insert([
            'email' => 'teste@exemplo.com',
            'token' => Hash::make('token_correto'),
            'created_at' => now(),
        ]);

        $response = $this->postJson('/api/v1/validar-token-recuperacao', [
            'email' => 'teste@exemplo.com',
            'token' => 'token_errado',
        ]);

        $response->assertStatus(401)
            ->assertJson([
                'sucesso' => false,
                'mensagem' => 'Token inválido',
            ]);
    }

    public function test_validar_token_recuperacao_expirado()
    {
        User::factory()->create([
            'email' => 'teste@exemplo.com',
        ]);

        $tokenAntigo = now()->subHours(2);
        DB::table('password_reset_tokens')->insert([
            'email' => 'teste@exemplo.com',
            'token' => Hash::make('token_teste'),
            'created_at' => $tokenAntigo,
        ]);

        $response = $this->postJson('/api/v1/validar-token-recuperacao', [
            'email' => 'teste@exemplo.com',
            'token' => 'token_teste',
        ]);

        $response->assertStatus(410)
            ->assertJson([
                'sucesso' => false,
                'mensagem' => 'Token expirado. Solicite um novo.',
            ]);
    }

    public function test_redefinir_senha()
    {
        $usuario = User::factory()->create([
            'email' => 'teste@exemplo.com',
            'password' => Hash::make('senha_antiga'),
        ]);

        $tokenPlaintext = 'token_teste_123456';
        DB::table('password_reset_tokens')->insert([
            'email' => 'teste@exemplo.com',
            'token' => Hash::make($tokenPlaintext),
            'created_at' => now(),
        ]);

        $response = $this->postJson('/api/v1/redefinir-senha', [
            'email' => 'teste@exemplo.com',
            'token' => $tokenPlaintext,
            'senha' => 'nova_senha_segura_8c',
            'senha_confirmation' => 'nova_senha_segura_8c',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'sucesso' => true,
                'mensagem' => 'Senha redefinida com sucesso',
            ]);

        // Verificar se senha foi atualizada
        $usuarioAtualizado = User::find($usuario->id);
        $this->assertTrue(Hash::check('nova_senha_segura_8c', $usuarioAtualizado->password));

        // Verificar se token foi deletado
        $this->assertNull(
            DB::table('password_reset_tokens')
                ->where('email', 'teste@exemplo.com')
                ->first()
        );
    }

    public function test_redefinir_senha_senhas_nao_conferem()
    {
        User::factory()->create([
            'email' => 'teste@exemplo.com',
        ]);

        $tokenPlaintext = 'token_teste_123456';
        DB::table('password_reset_tokens')->insert([
            'email' => 'teste@exemplo.com',
            'token' => Hash::make($tokenPlaintext),
            'created_at' => now(),
        ]);

        $response = $this->postJson('/api/v1/redefinir-senha', [
            'email' => 'teste@exemplo.com',
            'token' => $tokenPlaintext,
            'senha' => 'nova_senha_segura_8c',
            'senha_confirmation' => 'senha_diferente_123',
        ]);

        $response->assertStatus(422);
    }

    public function test_alterar_senha_autenticado()
    {
        $usuario = User::factory()->create([
            'password' => Hash::make('senha_atual'),
        ]);

        $token = $usuario->createToken('api-token')->plainTextToken;

        $response = $this->postJson('/api/v1/alterar-senha', [
            'senha_atual' => 'senha_atual',
            'senha_nova' => 'nova_senha_segura_8c',
            'senha_nova_confirmation' => 'nova_senha_segura_8c',
        ], [
            'Authorization' => "Bearer {$token}",
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'sucesso' => true,
                'mensagem' => 'Senha alterada com sucesso',
            ]);

        $usuarioAtualizado = User::find($usuario->id);
        $this->assertTrue(Hash::check('nova_senha_segura_8c', $usuarioAtualizado->password));
    }

    public function test_alterar_senha_senha_atual_incorreta()
    {
        $usuario = User::factory()->create([
            'password' => Hash::make('senha_correta'),
        ]);

        $token = $usuario->createToken('api-token')->plainTextToken;

        $response = $this->postJson('/api/v1/alterar-senha', [
            'senha_atual' => 'senha_errada',
            'senha_nova' => 'nova_senha_segura_8c',
            'senha_nova_confirmation' => 'nova_senha_segura_8c',
        ], [
            'Authorization' => "Bearer {$token}",
        ]);

        $response->assertStatus(401)
            ->assertJson([
                'sucesso' => false,
                'mensagem' => 'Senha atual está incorreta',
            ]);
    }

    public function test_renovar_token()
    {
        $usuario = User::factory()->create();
        $tokenAntigo = $usuario->createToken('api-token')->plainTextToken;

        $response = $this->postJson('/api/v1/renovar-token', [], [
            'Authorization' => "Bearer {$tokenAntigo}",
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'sucesso' => true,
                'mensagem' => 'Token renovado com sucesso',
            ])
            ->assertJsonStructure(['dados' => ['token', 'tipo_token', 'expira_em']]);

        $novoToken = $response->json('dados.token');
        $this->assertNotSame($tokenAntigo, $novoToken);

        // Novo token deve funcionar
        $this->getJson('/api/v1/me', [
            'Authorization' => "Bearer {$novoToken}",
        ])->assertStatus(200);
    }

    public function test_revogar_todos_tokens()
    {
        $usuario = User::factory()->create();
        $token1 = $usuario->createToken('api-token-1')->plainTextToken;
        $token2 = $usuario->createToken('api-token-2')->plainTextToken;

        $response = $this->postJson('/api/v1/revogar-todos-tokens', [], [
            'Authorization' => "Bearer {$token1}",
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'sucesso' => true,
                'mensagem' => 'Todos os tokens foram revogados com sucesso',
            ]);
    }
}
