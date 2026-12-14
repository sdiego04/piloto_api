<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

final class GerenciarFinanceiroTest extends TestCase
{
    use RefreshDatabase;

    public function test_cria_mensalidade_registra_pagamento_e_monta_visao_mensal(): void
    {
        $token = $this->cadastrarConta('financeiro@example.com');
        $mes = now()->format('Y-m');
        $data = now()->toDateString();
        $alunoId = $this->withToken($token)->postJson('/api/v1/alunos', $this->aluno())
            ->assertCreated()->json('data.id');
        $mensalidade = $this->withToken($token)->postJson('/api/v1/financeiro/mensalidades', [
            'alunoId' => $alunoId,
            'competencia' => $mes,
            'dataVencimento' => $data,
            'valor' => '150.00',
            'formaPagamento' => 'pix',
        ])->assertCreated()
            ->assertJsonPath('data.studentName', 'Aluno Financeiro')
            ->assertJsonPath('data.amount', 150)
            ->assertJsonPath('data.status', 'pending')
            ->json('data.id');
        $outraAcademia = $this->cadastrarConta('financeiro-outra@example.com');
        $this->withToken($token)->postJson('/api/v1/financeiro/mensalidades', [
            'alunoId' => $alunoId,
            'competencia' => now()->subMonth()->format('Y-m'),
            'dataVencimento' => now()->subMonth()->toDateString(),
            'valor' => '300.00',
            'formaPagamento' => 'boleto',
        ])->assertCreated();

        $this->withToken($token)->getJson("/api/v1/financeiro/visao-geral?mes={$mes}")
            ->assertOk()
            ->assertJsonPath('data.monthId', $mes)
            ->assertJsonPath('data.kpis.1.amount', 150)
            ->assertJsonPath('data.summary.balance', 0)
            ->assertJsonPath('data.tuitions.0.status', 'pending');

        $receber = fn () => $this->withToken($token)->postJson(
            "/api/v1/financeiro/mensalidades/{$mensalidade}/receber",
            ['dataPagamento' => $data],
        );
        $receber()->assertOk()
            ->assertJsonPath('data.status', 'paid')
            ->assertJsonPath('data.method', 'cash');
        $receber()->assertOk();

        $this->withToken($token)->postJson('/api/v1/financeiro/lancamentos', [
            'tipo' => 'expense',
            'descricao' => 'Material de limpeza',
            'valor' => '30.25',
            'data' => $data,
        ])->assertCreated()->assertJsonPath('data.amount', 30.25);

        $this->withToken($token)->getJson("/api/v1/financeiro/visao-geral?mes={$mes}")
            ->assertOk()
            ->assertJsonPath('data.kpis.0.amount', 150)
            ->assertJsonPath('data.kpis.1.amount', 0)
            ->assertJsonPath('data.summary.revenue', 150)
            ->assertJsonPath('data.summary.expense', 30.25)
            ->assertJsonPath('data.summary.balance', 119.75)
            ->assertJsonPath('data.tuitions.0.status', 'paid');

        self::assertSame(1, DB::table('lancamentos_financeiros')->where('mensalidade_uid', $mensalidade)->count());
        self::assertSame(2, DB::table('lancamentos_financeiros')->count());

        $this->withToken($token)->postJson('/api/v1/financeiro/mensalidades', [
            'alunoId' => $alunoId,
            'competencia' => $mes,
            'dataVencimento' => $data,
            'valor' => '150.00',
            'formaPagamento' => 'pix',
        ])->assertUnprocessable();
        $this->withToken($outraAcademia)->postJson('/api/v1/financeiro/mensalidades', [
            'alunoId' => $alunoId,
            'competencia' => $mes,
            'dataVencimento' => $data,
            'valor' => '150.00',
            'formaPagamento' => 'pix',
        ])->assertUnprocessable();
        $this->withToken($outraAcademia)->getJson("/api/v1/financeiro/visao-geral?mes={$mes}")
            ->assertOk()
            ->assertJsonCount(0, 'data.tuitions')
            ->assertJsonPath('data.summary.revenue', 0);
    }

    public function test_configuracao_de_gateway_usa_provedores_da_interface_e_isola_academias(): void
    {
        $token = $this->cadastrarConta('gateway@example.com');
        $outraAcademia = $this->cadastrarConta('gateway-outra@example.com');

        $this->withToken($token)->getJson('/api/v1/configuracoes/pagamentos')
            ->assertOk()
            ->assertJsonPath('data.provider', '')
            ->assertJsonPath('data.methods.0.id', 'pix')
            ->assertJsonPath('data.automaticCharge', true);

        $this->withToken($token)->putJson('/api/v1/configuracoes/pagamentos', [
            'provider' => 'mercado-pago',
            'account' => 'Academia Exemplo',
            'methods' => [
                ['id' => 'pix', 'enabled' => true],
                ['id' => 'card', 'enabled' => true],
                ['id' => 'boleto', 'enabled' => false],
                ['id' => 'cash', 'enabled' => true],
            ],
            'automaticCharge' => false,
            'reminder' => true,
        ])->assertOk()
            ->assertJsonPath('data.provider', 'mercado-pago')
            ->assertJsonPath('data.methods.2.enabled', false)
            ->assertJsonPath('data.automaticCharge', false);

        $this->withToken($outraAcademia)->getJson('/api/v1/configuracoes/pagamentos')
            ->assertOk()
            ->assertJsonPath('data.provider', '')
            ->assertJsonPath('data.account', '');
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
            'nomeCompleto' => 'Aluno Financeiro',
            'cpf' => '111.444.777-35',
            'dataNascimento' => '2000-01-01',
            'email' => 'aluno-financeiro@example.com',
            'telefone' => '(11) 99999-9999',
            'cep' => '01310-100',
            'rua' => 'Avenida Paulista',
            'numero' => '1000',
            'cidade' => 'São Paulo',
            'nomeEmergencia' => 'Contato Exemplo',
            'telefoneEmergencia' => '(11) 98888-8888',
            'plano' => 'mensal',
            'nomeTurma' => 'Iniciante',
            'faixa' => 'white',
            'dataInicio' => '2025-01-01',
            'diaVencimento' => 10,
            'notasLesao' => 'Nenhuma',
            'certificadoMedico' => false,
        ];
    }
}
