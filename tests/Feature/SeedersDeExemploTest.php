<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Dominio\Autenticacao\Servicos\AutenticacaoService;
use App\Dominio\ObjetoDeValor\Cpf;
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
        $usuarios = DB::table('usuarios')->where('academia_id', $usuario->academia_id)->get();
        self::assertCount(10, $usuarios);
        foreach ($usuarios as $exemplo) {
            new Cpf($exemplo->cpf);
            self::assertNotNull(app(AutenticacaoService::class)->login($exemplo->email, 'senha-de-teste'));
        }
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
            ->assertJsonCount(10, 'data')
            ->assertJsonPath('pagination.total', 20)
            ->assertJsonPath('data.0.cep', '01310100')
            ->assertJsonPath('data.0.cidade', 'São Paulo');

        config()->set('seeders.senha_exemplo', 'outra-senha');
        $this->seed(DatabaseSeeder::class);
        self::assertSame(1, DB::table('academias')->where('nome', 'Academia Exemplo (Seed)')->count());
        $alunos = DB::table('alunos')->where('academia_id', $usuario->academia_id)->get();
        self::assertCount(20, $alunos);
        foreach ($alunos as $exemplo) {
            new Cpf($exemplo->cpf);
            $this->assertDatabaseHas('graduacoes', [
                'aluno_id' => $exemplo->id,
                'faixa' => $exemplo->faixa,
                'origem' => 'cadastro',
                'data_graduacao' => null,
            ]);
        }
        self::assertSame(20, DB::table('graduacoes')->count());
        self::assertSame(10, DB::table('usuarios')->where('academia_id', $usuario->academia_id)->count());
        self::assertSame(10, DB::table('autenticacoes')->count());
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

    public function test_nao_cria_credenciais_pendentes_com_senha_diferente_da_existente(): void
    {
        config()->set('seeders.senha_exemplo', 'senha-de-teste');
        $this->seed(DatabaseSeeder::class);
        $usuarioId = DB::table('usuarios')->where('email', 'usuario09.seed@example.com')->value('id');
        DB::table('autenticacoes')->where('usuario_id', $usuarioId)->delete();
        config()->set('seeders.senha_exemplo', 'senha-diferente');

        try {
            $this->seed(DatabaseSeeder::class);
            self::fail('Uma senha diferente das credenciais existentes deveria ser recusada.');
        } catch (RuntimeException $exception) {
            self::assertStringContainsString('não corresponde', $exception->getMessage());
        }

        $this->assertDatabaseMissing('autenticacoes', ['usuario_id' => $usuarioId]);
        self::assertSame(9, DB::table('autenticacoes')->count());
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

    public function test_seeder_de_alunos_reverte_insercoes_ao_encontrar_conflito(): void
    {
        config()->set('seeders.senha_exemplo', 'senha-de-teste');
        $this->seed(DatabaseSeeder::class);
        DB::table('alunos')->where('email', 'aluno01.seed@example.com')->delete();
        DB::table('alunos')->where('email', 'aluno05.seed@example.com')->update(['cpf' => '00000000000']);

        try {
            $this->seed(AlunoSeeder::class);
            self::fail('O conflito deveria impedir o seed.');
        } catch (RuntimeException $exception) {
            self::assertStringContainsString('outro CPF', $exception->getMessage());
        }

        $this->assertDatabaseMissing('alunos', ['email' => 'aluno01.seed@example.com']);
        self::assertSame(19, DB::table('alunos')->count());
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
