<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Dominio\Autenticacao\Servicos\AutenticacaoService;
use App\Dominio\Usuario\Application\IdentidadeUsuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

final class CadastroAlunoTest extends TestCase
{
    use RefreshDatabase;

    public function test_cadastra_atualiza_e_recupera_endereco(): void
    {
        $token = $this->cadastrarConta('responsavel@example.com');
        $dados = $this->aluno();

        $criado = $this->withToken($token)->postJson('/api/v1/alunos', $dados)
            ->assertCreated()
            ->assertJsonPath('data.cep', '01310100')
            ->assertJsonPath('data.rua', 'Avenida Paulista')
            ->assertJsonPath('data.numero', '1000')
            ->assertJsonPath('data.cidade', 'São Paulo');
        $id = $criado->json('data.id');

        $dados['cep'] = '';
        $dados['rua'] = 'Rua Nova';
        $dados['numero'] = '42';
        $dados['cidade'] = 'Campinas';
        $this->withToken($token)->putJson("/api/v1/alunos/{$id}", $dados)
            ->assertOk()->assertJsonPath('data.cep', '')->assertJsonPath('data.rua', 'Rua Nova')
            ->assertJsonPath('data.nivel', 'beginner');

        $this->withToken($token)->getJson("/api/v1/alunos/{$id}")
            ->assertOk()->assertJsonPath('data.numero', '42')->assertJsonPath('data.cidade', 'Campinas');
        $this->withToken($token)->getJson('/api/v1/alunos?page=1&pageSize=100')
            ->assertOk()->assertJsonPath('pagination.total', 1)->assertJsonPath('data.0.id', $id);
    }

    public function test_exige_autenticacao_e_isola_alunos_entre_academias(): void
    {
        $primeiro = $this->cadastrarConta('primeiro@example.com');
        $segundo = $this->cadastrarConta('segundo@example.com');
        $id = $this->withToken($primeiro)->postJson('/api/v1/alunos', $this->aluno())
            ->assertCreated()->json('data.id');
        $usuarioId = DB::table('usuarios')->where('email', 'primeiro@example.com')->value('id');

        $this->withoutHeader('Authorization')->getJson('/api/v1/alunos')->assertUnauthorized();
        $this->getJson("/api/v1/usuarios/{$usuarioId}")->assertUnauthorized();
        $this->withToken($segundo)->getJson('/api/v1/alunos')->assertOk()->assertJsonCount(0, 'data');
        $this->withToken($segundo)->getJson("/api/v1/usuarios/{$usuarioId}")->assertNotFound();
        $this->withToken($segundo)->getJson("/api/v1/alunos/{$id}")->assertNotFound();
        $this->withToken($segundo)->putJson("/api/v1/alunos/{$id}", $this->aluno())->assertNotFound();
        $this->withToken($segundo)->deleteJson("/api/v1/alunos/{$id}")->assertNotFound();
        $this->withToken($primeiro)->getJson("/api/v1/alunos/{$id}")->assertOk();
    }

    public function test_rejeita_cep_invalido_e_aceita_endereco_vazio(): void
    {
        $token = $this->cadastrarConta('aluno@example.com');
        $dados = $this->aluno();
        $dados['cep'] = '12345-67';
        $this->withToken($token)->postJson('/api/v1/alunos', $dados)
            ->assertUnprocessable()->assertJsonValidationErrors('cep');

        foreach (['cep', 'rua', 'numero', 'cidade'] as $campo) {
            $dados[$campo] = '';
        }
        $this->withToken($token)->postJson('/api/v1/alunos', $dados)
            ->assertCreated()->assertJsonPath('data.cep', '')->assertJsonPath('data.cidade', '');
    }

    public function test_usuarios_da_mesma_academia_compartilham_alunos(): void
    {
        $primeiro = $this->cadastrarConta('dono@example.com');
        $alunoId = $this->withToken($primeiro)->postJson('/api/v1/alunos', $this->aluno())
            ->assertCreated()->json('data.id');
        $academiaId = DB::table('usuarios')->where('email', 'dono@example.com')->value('academia_id');
        $outro = app(IdentidadeUsuario::class)->criar(
            (int) $academiaId,
            'Outro Responsável',
            'outro@example.com',
            'fisica',
            '52998224725',
        );
        app(AutenticacaoService::class)->criarCredencial($outro->id, 'senha-segura');
        $token = $this->postJson('/api/v1/autenticacao/login', [
            'email' => 'outro@example.com',
            'senha' => 'senha-segura',
        ])->assertOk()->json('dados.access_token');

        $this->withToken($token)->getJson("/api/v1/alunos/{$alunoId}")->assertOk()
            ->assertJsonPath('data.cidade', 'São Paulo');
    }

    public function test_rejeita_documentos_e_duplicidade_na_mesma_academia(): void
    {
        $token = $this->cadastrarConta('cpf@example.com');
        $dados = $this->aluno();
        $dados['cpf'] = '111.111.111-11';
        $this->withToken($token)->postJson('/api/v1/alunos', $dados)
            ->assertUnprocessable()->assertJsonValidationErrors('cpf');

        $dados = $this->aluno();
        $this->withToken($token)->postJson('/api/v1/alunos', $dados)->assertCreated();
        $this->withToken($token)->postJson('/api/v1/alunos', $dados)
            ->assertUnprocessable()->assertJsonValidationErrors(['cpf', 'email']);
    }

    public function test_login_renova_e_revoga_sessao(): void
    {
        $token = $this->cadastrarConta('login@example.com');
        $registro = DB::table('autenticacoes')->where('token', hash('sha256', $token))->first();
        self::assertNotNull($registro);
        self::assertNotSame($token, $registro->token);

        $login = $this->postJson('/api/v1/autenticacao/login', [
            'email' => 'login@example.com',
            'senha' => 'senha-segura',
        ])->assertOk();
        $refresh = $login->json('dados.refresh_token');
        $sessao = $this->postJson('/api/v1/autenticacao/renovar', ['refresh_token' => $refresh])->assertOk();
        $novoToken = $sessao->json('dados.access_token');
        $this->postJson('/api/v1/autenticacao/renovar', ['refresh_token' => $refresh])->assertUnauthorized();
        $this->withToken($novoToken)->postJson('/api/v1/autenticacao/logout')->assertOk();
        $this->withToken($novoToken)->getJson('/api/v1/alunos')->assertUnauthorized();
        $this->postJson('/api/v1/autenticacao/renovar', [
            'refresh_token' => $sessao->json('dados.refresh_token'),
        ])->assertUnauthorized();

        $sessaoExpirada = $this->postJson('/api/v1/autenticacao/login', [
            'email' => 'login@example.com',
            'senha' => 'senha-segura',
        ])->assertOk();
        $tokenExpirado = $sessaoExpirada->json('dados.access_token');
        $refreshExpirado = $sessaoExpirada->json('dados.refresh_token');
        DB::table('autenticacoes')->where('token', hash('sha256', $tokenExpirado))
            ->update(['data_expiracao_token' => now()->subMinute()]);
        $this->withToken($tokenExpirado)->postJson('/api/v1/autenticacao/logout', [
            'refresh_token' => $refreshExpirado,
        ])->assertOk();
        $this->postJson('/api/v1/autenticacao/renovar', ['refresh_token' => $refreshExpirado])->assertUnauthorized();
    }

    public function test_historico_preserva_ordem_e_faixa_atual_em_registros_retroativos(): void
    {
        $token = $this->cadastrarConta('graduacao@example.com');
        $aluno = $this->aluno();
        $id = $this->withToken($token)->postJson('/api/v1/alunos', $aluno)->assertCreated()->json('data.id');
        $url = "/api/v1/alunos/{$id}/graduacoes";

        $this->withToken($token)->getJson($url)->assertOk()
            ->assertJsonCount(1, 'data')->assertJsonPath('data.0.data', null)
            ->assertJsonPath('data.0.origem', 'cadastro');
        $this->withToken($token)->postJson($url, ['faixa' => 'blue', 'grau' => 1, 'data' => '2024-01-01'])
            ->assertCreated()->assertJsonPath('data.grau', 1);
        $this->withToken($token)->postJson($url, ['faixa' => 'yellow', 'grau' => null, 'data' => '2023-01-01'])
            ->assertCreated();
        $this->withToken($token)->getJson("/api/v1/alunos/{$id}")
            ->assertOk()->assertJsonPath('data.faixa', 'blue')->assertJsonPath('data.nivel', 'intermediate');
        $this->withToken($token)->postJson($url, ['faixa' => 'purple', 'grau' => 2, 'data' => '2024-01-01'])
            ->assertCreated();
        $this->withToken($token)->getJson($url)->assertOk()->assertJsonCount(4, 'data')
            ->assertJsonPath('data.0.faixa', 'purple')->assertJsonPath('data.1.faixa', 'blue')
            ->assertJsonPath('data.2.faixa', 'yellow')->assertJsonPath('data.3.data', null);
        $this->withToken($token)->getJson("/api/v1/alunos/{$id}")->assertOk()
            ->assertJsonPath('data.faixa', 'purple')->assertJsonPath('data.nivel', 'intermediate');

        $aluno['faixa'] = 'black';
        $this->withToken($token)->putJson("/api/v1/alunos/{$id}", $aluno)
            ->assertUnprocessable()->assertJsonValidationErrors('faixa');
        $this->withToken($token)->postJson($url, ['faixa' => 'black', 'grau' => -1, 'data' => now()->addDay()->toDateString()])
            ->assertUnprocessable()->assertJsonValidationErrors(['grau', 'data']);
    }

    public function test_historico_exige_autenticacao_e_respeita_academia(): void
    {
        $primeiro = $this->cadastrarConta('dono-graduacao@example.com');
        $outro = $this->cadastrarConta('outra-graduacao@example.com');
        $id = $this->withToken($primeiro)->postJson('/api/v1/alunos', $this->aluno())->assertCreated()->json('data.id');
        $url = "/api/v1/alunos/{$id}/graduacoes";

        $this->withoutHeader('Authorization')->getJson($url)->assertUnauthorized();
        $this->withToken($outro)->getJson($url)->assertNotFound();
        $this->withToken($outro)->postJson($url, ['faixa' => 'blue', 'data' => '2024-01-01'])->assertNotFound();
        $this->withToken($primeiro)->getJson($url)->assertJsonCount(1, 'data');
    }

    public function test_migracao_preserva_faixa_existente_sem_inventar_data(): void
    {
        $token = $this->cadastrarConta('migracao@example.com');
        $id = $this->withToken($token)->postJson('/api/v1/alunos', $this->aluno())->assertCreated()->json('data.id');
        Schema::drop('graduacoes');
        $migracao = require database_path('migrations/2026_12_08_000004_create_graduacoes_table.php');
        $migracao->up();

        $this->withToken($token)->getJson("/api/v1/alunos/{$id}/graduacoes")->assertOk()
            ->assertJsonCount(1, 'data')->assertJsonPath('data.0.faixa', 'white')
            ->assertJsonPath('data.0.data', null)->assertJsonPath('data.0.origem', 'migracao');
    }

    private function cadastrarConta(string $email): string
    {
        return $this->postJson('/api/v1/autenticacao/registrar', [
            'nomeAcademia' => 'Academia Exemplo',
            'nomeUsuario' => 'Pessoa Responsável',
            'email' => $email,
            'tipoPessoa' => 'fisica',
            'documento' => '529.982.247-25',
            'senha' => 'senha-segura',
        ])->assertCreated()->json('dados.access_token');
    }

    /** @return array<string, mixed> */
    private function aluno(): array
    {
        return [
            'nomeCompleto' => 'Aluno Exemplo',
            'cpf' => '111.444.777-35',
            'dataNascimento' => '2000-01-01',
            'email' => 'aluno@example.com',
            'telefone' => '(11) 99999-9999',
            'cep' => '01310-100',
            'rua' => 'Avenida Paulista',
            'numero' => '1000',
            'cidade' => 'São Paulo',
            'nomeEmergencia' => 'Contato Exemplo',
            'telefoneEmergencia' => '(11) 98888-8888',
            'plano' => 'mensal',
            'nomeTurma' => 'Adulto',
            'faixa' => 'white',
            'dataInicio' => '2025-01-01',
            'diaVencimento' => 10,
            'notasLesao' => 'Nenhuma',
            'certificadoMedico' => false,
        ];
    }
}
