<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

final class GerenciarTurmasTest extends TestCase
{
    use RefreshDatabase;

    public function test_cria_turma_e_persiste_presenca_na_semana(): void
    {
        $token = $this->cadastrarConta('turmas@example.com');
        $segunda = now()->startOfWeek()->toDateString();
        $alunoId = $this->withToken($token)->postJson('/api/v1/alunos', $this->aluno())
            ->assertCreated()->json('data.id');
        $turma = $this->withToken($token)->postJson('/api/v1/turmas', [
            'nome' => 'Avançado',
            'nivel' => 'advanced',
            'professor' => 'Diego Santos',
            'horarios' => [['diaSemana' => 1, 'inicio' => '19:00', 'fim' => '20:30']],
            'alunosIds' => [$alunoId],
        ])->assertCreated()
            ->assertJsonPath('data.nome', 'Avançado')
            ->assertJsonPath('data.alunosIds.0', $alunoId)
            ->json('data.id');

        $this->withToken($token)->getJson("/api/v1/turmas/semana?inicioSemana={$segunda}")
            ->assertOk()
            ->assertJsonPath('data.weekStart', $segunda)
            ->assertJsonPath('data.sessions.0.templateId', $turma)
            ->assertJsonPath('data.sessions.0.students.0.id', $alunoId)
            ->assertJsonPath('data.sessions.0.students.0.present', false);

        $this->withToken($token)->putJson("/api/v1/turmas/{$turma}/presencas", [
            'data' => $segunda,
            'alunoId' => $alunoId,
            'presente' => true,
        ])->assertOk();

        $this->withToken($token)->getJson("/api/v1/turmas/semana?inicioSemana={$segunda}")
            ->assertOk()
            ->assertJsonPath('data.sessions.0.students.0.present', true);
        self::assertSame(1, DB::table('presencas_turmas')->count());

        $this->withToken($token)->putJson("/api/v1/turmas/{$turma}/presencas", [
            'data' => $segunda,
            'alunoId' => $alunoId,
            'presente' => false,
        ])->assertOk();
        self::assertSame(1, DB::table('presencas_turmas')->count());
    }

    public function test_turmas_e_presencas_respeitam_a_academia_e_vinculo_do_aluno(): void
    {
        $primeiro = $this->cadastrarConta('primeira-turma@example.com');
        $segundo = $this->cadastrarConta('segunda-turma@example.com');
        $turma = $this->withToken($primeiro)->postJson('/api/v1/turmas', [
            'nome' => 'Iniciante',
            'nivel' => 'beginner',
            'professor' => 'Rafael Mendes',
            'horarios' => [['diaSemana' => 1, 'inicio' => '07:00', 'fim' => '08:00']],
        ])->assertCreated()->json('data.id');
        $aluno = $this->withToken($segundo)->postJson('/api/v1/alunos', $this->aluno('Iniciante'))
            ->assertCreated()->json('data.id');

        $this->withToken($segundo)->getJson("/api/v1/turmas/{$turma}")->assertNotFound();
        $this->withToken($primeiro)->postJson('/api/v1/turmas', [
            'nome' => 'Alunos externos',
            'nivel' => 'beginner',
            'professor' => 'Rafael Mendes',
            'horarios' => [['diaSemana' => 2, 'inicio' => '07:00', 'fim' => '08:00']],
            'alunosIds' => [$aluno],
        ])->assertUnprocessable();
        $this->withToken($primeiro)->putJson("/api/v1/turmas/{$turma}/presencas", [
            'data' => now()->startOfWeek()->toDateString(),
            'alunoId' => $aluno,
            'presente' => true,
        ])->assertUnprocessable();
        self::assertSame(0, DB::table('presencas_turmas')->count());
    }

    public function test_busca_alunos_por_nome_limitada_a_academia_e_rejeita_ids_duplicados(): void
    {
        $token = $this->cadastrarConta('busca-turma@example.com');
        $outraAcademia = $this->cadastrarConta('busca-outra-turma@example.com');
        $aluno = $this->withToken($token)->postJson('/api/v1/alunos', $this->aluno())
            ->assertCreated()->json('data.id');
        $this->withToken($outraAcademia)->postJson('/api/v1/alunos', $this->aluno())
            ->assertCreated();
        $turma = $this->withToken($token)->postJson('/api/v1/turmas', [
            'nome' => 'Turma de busca',
            'nivel' => 'beginner',
            'professor' => 'Rafael Mendes',
            'horarios' => [['diaSemana' => 2, 'inicio' => '07:00', 'fim' => '08:00']],
            'alunosIds' => [$aluno],
        ])->assertCreated()->json('data.id');

        $this->withToken($token)->getJson('/api/v1/turmas/alunos?nome=Aluno')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $aluno)
            ->assertJsonPath('data.0.name', 'Aluno Exemplo');
        $this->withToken($token)->getJson("/api/v1/turmas/alunos?nome=Aluno&turmaId={$turma}")
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $aluno);
        $this->withToken($token)->getJson("/api/v1/turmas/{$turma}/alunos")
            ->assertOk()
            ->assertJsonPath('data.0.id', $aluno);
        $this->withToken($token)->getJson('/api/v1/turmas/alunos?nome=A')
            ->assertUnprocessable()
            ->assertJsonValidationErrors('nome');

        $this->withToken($token)->postJson('/api/v1/turmas', [
            'nome' => 'Turma duplicada',
            'nivel' => 'beginner',
            'professor' => 'Rafael Mendes',
            'horarios' => [['diaSemana' => 2, 'inicio' => '07:00', 'fim' => '08:00']],
            'alunosIds' => [$aluno, $aluno],
        ])->assertUnprocessable()->assertJsonValidationErrors('alunosIds.1');
    }

    public function test_rejeita_horarios_invalidos_e_turmas_com_nomes_duplicados(): void
    {
        $token = $this->cadastrarConta('validacao-turma@example.com');
        $this->withToken($token)->getJson('/api/v1/turmas/semana?inicioSemana=2025-01-07')
            ->assertUnprocessable()->assertJsonValidationErrors('inicioSemana');
        $turma = [
            'nome' => 'Kids',
            'nivel' => 'kids',
            'professor' => 'Marina Alves',
            'horarios' => [['diaSemana' => 3, 'inicio' => '18:00', 'fim' => '17:00']],
        ];
        $this->withToken($token)->postJson('/api/v1/turmas', $turma)->assertUnprocessable();

        $turma['horarios'][0]['fim'] = '19:00';
        $this->withToken($token)->postJson('/api/v1/turmas', $turma)->assertCreated();
        $this->withToken($token)->postJson('/api/v1/turmas', $turma)->assertUnprocessable();
    }

    public function test_atualiza_e_exclui_turma_e_protege_vinculos_de_alunos(): void
    {
        $token = $this->cadastrarConta('crud-turma@example.com');
        $base = [
            'nivel' => 'beginner',
            'professor' => 'Rafael Mendes',
            'horarios' => [['diaSemana' => 1, 'inicio' => '07:00', 'fim' => '08:00']],
        ];
        $alunoId = $this->withToken($token)->postJson('/api/v1/alunos', $this->aluno('Iniciante'))
            ->assertCreated()->json('data.id');
        $turmaComAluno = $this->withToken($token)->postJson('/api/v1/turmas', [
            'nome' => 'Iniciante',
            ...$base,
            'alunosIds' => [$alunoId],
        ])->assertCreated()->json('data.id');

        $this->withToken($token)->putJson("/api/v1/turmas/{$turmaComAluno}", [
            'nome' => 'Novos alunos',
            ...$base,
        ])->assertOk()
            ->assertJsonPath('data.nome', 'Novos alunos')
            ->assertJsonPath('data.alunosIds.0', $alunoId);
        $this->withToken($token)->deleteJson("/api/v1/turmas/{$turmaComAluno}")->assertUnprocessable();

        $turmaVazia = $this->withToken($token)->postJson('/api/v1/turmas', ['nome' => 'Kids', ...$base])
            ->assertCreated()->json('data.id');
        $this->withToken($token)->putJson("/api/v1/turmas/{$turmaVazia}", [
            'nome' => 'Kids tarde',
            ...$base,
            'horarios' => [['diaSemana' => 3, 'inicio' => '17:00', 'fim' => '18:00']],
        ])->assertOk()->assertJsonPath('data.nome', 'Kids tarde');
        $this->withToken($token)->deleteJson("/api/v1/turmas/{$turmaVazia}")
            ->assertOk()->assertJsonPath('message', 'Turma excluída.');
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
    private function aluno(string $nomeTurma = 'Avançado'): array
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
            'nomeTurma' => $nomeTurma,
            'faixa' => 'white',
            'dataInicio' => '2025-01-01',
            'diaVencimento' => 10,
            'notasLesao' => 'Nenhuma',
            'certificadoMedico' => false,
        ];
    }
}
