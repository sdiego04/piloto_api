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

    public function test_menor_exige_responsavel_e_contrato_e_preserva_copia(): void
    {
        $token = $this->cadastrarConta('contrato@example.com');
        $modelo = $this->withToken($token)->postJson('/api/v1/modelos-contrato', [
            'nome' => 'Matrícula', 'conteudo' => 'Texto original',
        ])->assertCreated()->json('data.id');
        $dados = $this->aluno();
        $dados['dataNascimento'] = now()->subYears(18)->addDay()->toDateString();
        $this->withToken($token)->postJson('/api/v1/alunos', $dados)->assertUnprocessable();
        $dados['responsavel'] = [
            'nome' => 'Responsável Exemplo', 'cpf' => '529.982.247-25',
            'telefone' => '(11) 99999-1234', 'email' => 'pais@example.com', 'parentesco' => 'Mãe',
        ];
        $this->withToken($token)->postJson('/api/v1/alunos', $dados)->assertUnprocessable();
        $dados['modeloContratoId'] = $modelo;
        $id = $this->withToken($token)->postJson('/api/v1/alunos', $dados)->assertCreated()
            ->assertJsonPath('data.responsavel.cpf', '52998224725')->json('data.id');
        $this->withToken($token)->putJson("/api/v1/modelos-contrato/{$modelo}", [
            'nome' => 'Novo nome', 'conteudo' => 'Texto novo',
        ])->assertOk();
        $this->withToken($token)->getJson("/api/v1/alunos/{$id}/contrato")->assertOk()
            ->assertJsonPath('data.conteudo', 'Texto original')
            ->assertJsonPath('data.responsavel.nome', 'Responsável Exemplo');
        unset($dados['modeloContratoId']);
        $dados['responsavel']['nome'] = 'Outro responsável';
        $this->withToken($token)->putJson("/api/v1/alunos/{$id}", $dados)->assertOk()
            ->assertJsonPath('data.responsavel.nome', 'Outro responsável');
        $this->withToken($token)->getJson("/api/v1/alunos/{$id}/contrato")->assertOk()
            ->assertJsonPath('data.responsavel.nome', 'Responsável Exemplo');
    }

    public function test_contratos_respeitam_permissoes_isolamento_e_rollback(): void
    {
        $admin = $this->cadastrarConta('admin-contrato@example.com');
        $outro = $this->cadastrarConta('outra-academia@example.com');
        $modelo = $this->withToken($outro)->postJson('/api/v1/modelos-contrato', [
            'nome' => 'Privado', 'conteudo' => 'Texto privado',
        ])->assertCreated()->json('data.id');
        $academiaId = DB::table('usuarios')->where('email', 'admin-contrato@example.com')->value('academia_id');
        $usuario = app(IdentidadeUsuario::class)->criar((int) $academiaId, 'Usuário', 'comum@example.com', 'fisica', '52998224725');
        app(AutenticacaoService::class)->criarCredencial($usuario->id, 'senha-segura');
        $comum = $this->postJson('/api/v1/autenticacao/login', ['email' => 'comum@example.com', 'senha' => 'senha-segura'])
            ->assertOk()->assertJsonPath('dados.administrador', false)->json('dados.access_token');
        $this->withToken($comum)->getJson('/api/v1/modelos-contrato')->assertOk()->assertJsonCount(1, 'data');
        $this->withToken($comum)->postJson('/api/v1/modelos-contrato', ['nome' => 'Teste', 'conteudo' => 'Teste'])->assertForbidden();
        $this->withToken($admin)->putJson("/api/v1/modelos-contrato/{$modelo}", ['nome' => 'Teste', 'conteudo' => 'Teste'])->assertNotFound();
        $dados = $this->aluno();
        $dados['modeloContratoId'] = $modelo;
        $this->withToken($admin)->postJson('/api/v1/alunos', $dados)->assertUnprocessable();
        self::assertSame(0, DB::table('alunos')->count());
    }

    public function test_limite_de_18_anos_e_cpf_do_responsavel(): void
    {
        $token = $this->cadastrarConta('idade@example.com');
        $dados = $this->aluno();
        $dados['dataNascimento'] = now()->subYears(18)->toDateString();
        $this->withToken($token)->postJson('/api/v1/alunos', $dados)->assertCreated();
        $dados['cpf'] = '90000000175';
        $dados['email'] = 'menor@example.com';
        $dados['dataNascimento'] = now()->subYears(18)->addDay()->toDateString();
        $dados['modeloContratoId'] = 'padrao';
        $dados['responsavel'] = [
            'nome' => 'Responsável', 'cpf' => '11111111111', 'telefone' => '11999991234',
            'email' => 'pais@example.com', 'parentesco' => 'Pai',
        ];
        $this->withToken($token)->postJson('/api/v1/alunos', $dados)->assertUnprocessable();
    }

    public function test_migracao_define_apenas_primeiro_usuario_de_cada_academia_como_administrador(): void
    {
        $this->cadastrarConta('primeira-academia@example.com');
        $this->cadastrarConta('segunda-academia@example.com');
        $academiaId = DB::table('usuarios')->where('email', 'primeira-academia@example.com')->value('academia_id');
        $comum = app(IdentidadeUsuario::class)->criar((int) $academiaId, 'Usuário', 'comum-migracao@example.com', 'fisica', '52998224725');
        $migration = require database_path('migrations/2026_12_08_000005_adicionar_administrador_a_usuarios.php');
        $migration->down();
        $migration->up();
        self::assertTrue((bool) DB::table('usuarios')->where('email', 'primeira-academia@example.com')->value('administrador'));
        self::assertTrue((bool) DB::table('usuarios')->where('email', 'segunda-academia@example.com')->value('administrador'));
        self::assertFalse((bool) DB::table('usuarios')->where('id', $comum->id)->value('administrador'));
    }

    public function test_contrato_de_adulto_sem_responsavel_nao_e_convertido_silenciosamente(): void
    {
        $token = $this->cadastrarConta('idade-contrato@example.com');
        $dados = $this->aluno();
        $dados['responsavel'] = [];
        $this->withToken($token)->postJson('/api/v1/alunos', $dados)->assertUnprocessable();
        unset($dados['responsavel']);
        $dados['modeloContratoId'] = 'padrao';
        $id = $this->withToken($token)->postJson('/api/v1/alunos', $dados)->assertCreated()->json('data.id');
        unset($dados['modeloContratoId']);
        $dados['dataNascimento'] = now()->subYears(10)->toDateString();
        $dados['responsavel'] = [
            'nome' => 'Responsável', 'cpf' => '52998224725', 'telefone' => '11999991234',
            'email' => 'pais@example.com', 'parentesco' => 'Pai',
        ];
        $this->withToken($token)->putJson("/api/v1/alunos/{$id}", $dados)->assertUnprocessable();
        $this->withToken($token)->getJson("/api/v1/alunos/{$id}")->assertOk()
            ->assertJsonPath('data.dataNascimento', '2000-01-01')->assertJsonPath('data.responsavel', null);
    }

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
