<?php

declare(strict_types=1);

namespace Tests\Feature;

use Database\Seeders\AcademiaSeeder;
use Database\Seeders\AlunoSeeder;
use Database\Seeders\AutenticacaoSeeder;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\UsuarioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Tests\TestCase;

final class SeedersDeExemploTest extends TestCase
{
    use RefreshDatabase;

    public function test_cria_dados_relacionados_com_login_e_preserva_registros_na_reexecucao(): void
    {
        config()->set('seeders.senha_exemplo', 'senha-de-teste');
        $this->seed(DatabaseSeeder::class);

        $usuario = DB::table('usuarios')->where('email', 'responsavel.seed@example.com')->first();
        $aluno = DB::table('alunos')->where('email', 'aluno.seed@example.com')->first();
        $credencial = DB::table('autenticacoes')->where('usuario_id', $usuario->id)->first();
        self::assertSame($usuario->academia_id, $aluno->academia_id);
        self::assertTrue(password_verify('senha-de-teste', $credencial->senha_hash));
        self::assertNull($credencial->token);
        self::assertNull($credencial->refresh_token);
        $this->assertDatabaseHas('graduacoes', [
            'aluno_id' => $aluno->id,
            'faixa' => 'white',
            'data_graduacao' => null,
            'origem' => 'cadastro',
        ]);

        $this->postJson('/api/v1/autenticacao/login', [
            'email' => 'responsavel.seed@example.com',
            'senha' => 'senha-incorreta',
        ])->assertUnauthorized();

        $token = $this->postJson('/api/v1/autenticacao/login', [
            'email' => 'responsavel.seed@example.com',
            'senha' => 'senha-de-teste',
        ])->assertOk()->json('dados.access_token');
        $this->withToken($token)->getJson('/api/v1/alunos')->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.cep', '01310100')
            ->assertJsonPath('data.0.cidade', 'São Paulo');

        config()->set('seeders.senha_exemplo', 'outra-senha');
        $this->seed(DatabaseSeeder::class);
        self::assertSame(1, DB::table('academias')->where('nome', 'Academia Exemplo (Seed)')->count());
        self::assertSame(1, DB::table('alunos')->where('academia_id', $usuario->academia_id)->count());
        $atual = DB::table('autenticacoes')->where('usuario_id', $usuario->id)->first();
        self::assertSame($credencial->senha_hash, $atual->senha_hash);
        self::assertSame(hash('sha256', $token), $atual->token);
    }

    public function test_reverte_se_senha_nao_for_configurada(): void
    {
        config()->set('seeders.senha_exemplo', null);

        try {
            $this->seed(DatabaseSeeder::class);
            self::fail('A senha deveria ser obrigatória.');
        } catch (RuntimeException $exception) {
            self::assertStringContainsString('SEED_SENHA_EXEMPLO', $exception->getMessage());
        }

        $this->assertDatabaseMissing('academias', ['nome' => 'Academia Exemplo (Seed)']);
        $this->assertDatabaseMissing('usuarios', ['email' => 'responsavel.seed@example.com']);
    }

    public function test_nao_assume_usuario_existente_com_email_reservado(): void
    {
        DB::table('usuarios')->insert([
            'uid' => 'usuario-existente',
            'email' => 'responsavel.seed@example.com',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        config()->set('seeders.senha_exemplo', 'senha-de-teste');

        try {
            $this->seed(DatabaseSeeder::class);
            self::fail('O conflito de e-mail deveria ser informado.');
        } catch (RuntimeException $exception) {
            self::assertStringContainsString('já está em uso', $exception->getMessage());
        }

        $this->assertDatabaseMissing('academias', ['nome' => 'Academia Exemplo (Seed)']);
        self::assertSame(0, DB::table('autenticacoes')->count());
    }

    public function test_bloqueia_seeders_individuais_em_producao(): void
    {
        $ambiente = app()->environment();
        app()->instance('env', 'production');
        try {
            foreach ([DatabaseSeeder::class, AcademiaSeeder::class, UsuarioSeeder::class, AutenticacaoSeeder::class, AlunoSeeder::class] as $seeder) {
                try {
                    app($seeder)->run();
                    self::fail("{$seeder} deveria ser bloqueado.");
                } catch (RuntimeException $exception) {
                    self::assertStringContainsString('ambiente local ou de testes', $exception->getMessage());
                }
            }
        } finally {
            app()->instance('env', $ambiente);
        }
    }

    public function test_nao_assume_academia_existente_com_outros_dados(): void
    {
        $id = DB::table('academias')->insertGetId([
            'nome' => 'Academia Exemplo (Seed)',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('usuarios')->insert([
            'uid' => 'usuario-existente',
            'academia_id' => $id,
            'email' => 'outro@example.com',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        config()->set('seeders.senha_exemplo', 'senha-de-teste');

        try {
            $this->seed(DatabaseSeeder::class);
            self::fail('O conflito de academia deveria ser informado.');
        } catch (RuntimeException $exception) {
            self::assertStringContainsString('associado a outros dados', $exception->getMessage());
        }

        $this->assertDatabaseMissing('usuarios', ['email' => 'responsavel.seed@example.com']);
    }
}
