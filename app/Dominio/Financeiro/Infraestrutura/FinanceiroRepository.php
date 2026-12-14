<?php

declare(strict_types=1);

namespace App\Dominio\Financeiro\Infraestrutura;

use App\Dominio\Financeiro\Contratos\FinanceiroRepositorio;
use App\Dominio\Financeiro\DTOS\VisaoFinanceira;
use App\Dominio\Financeiro\Entidades\FormaPagamento;
use App\Dominio\Financeiro\Entidades\LancamentoFinanceiro;
use App\Dominio\Financeiro\Entidades\Mensalidade;
use App\Dominio\Financeiro\Entidades\StatusMensalidade;
use DateTimeImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use LogicException;
use stdClass;

final class FinanceiroRepository implements FinanceiroRepositorio
{
    public function mensalidadeExiste(int $academiaId, string $alunoId, string $competencia): bool
    {
        return DB::table('mensalidades_financeiras')
            ->where('academia_id', $academiaId)
            ->where('aluno_uid', $alunoId)
            ->where('competencia', $competencia)
            ->exists();
    }

    public function salvarMensalidade(Mensalidade $mensalidade): Mensalidade
    {
        $uid = $mensalidade->id ?? (string) Str::uuid();
        DB::table('mensalidades_financeiras')->insert([
            'uid' => $uid,
            'academia_id' => $mensalidade->academiaId,
            'aluno_uid' => $mensalidade->alunoId,
            'aluno_nome' => $mensalidade->alunoNome,
            'competencia' => $mensalidade->competencia,
            'data_vencimento' => $mensalidade->dataVencimento,
            'valor_centavos' => $mensalidade->valorCentavos,
            'forma_pagamento' => $mensalidade->formaPagamento->value,
            'status' => $mensalidade->status->value,
            'paga_em' => $mensalidade->pagaEm?->format('Y-m-d H:i:s'),
            'gateway_cobranca_id' => $mensalidade->gatewayCobrancaId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return $this->buscarMensalidade($mensalidade->academiaId, $uid)
            ?? throw new LogicException('A mensalidade persistida não foi encontrada.');
    }

    public function buscarMensalidade(int $academiaId, string $id): ?Mensalidade
    {
        $registro = DB::table('mensalidades_financeiras')
            ->where('academia_id', $academiaId)
            ->where('uid', $id)
            ->first();

        return $registro === null ? null : $this->mensalidade($registro);
    }

    public function registrarPagamento(Mensalidade $mensalidade, LancamentoFinanceiro $lancamento): Mensalidade
    {
        return DB::transaction(function () use ($mensalidade, $lancamento): Mensalidade {
            $atualizadas = DB::table('mensalidades_financeiras')
                ->where('academia_id', $mensalidade->academiaId)
                ->where('uid', $mensalidade->id)
                ->where('status', StatusMensalidade::Pendente->value)
                ->update([
                    'status' => StatusMensalidade::Paga->value,
                    'forma_pagamento' => $mensalidade->formaPagamento->value,
                    'paga_em' => $mensalidade->pagaEm?->format('Y-m-d H:i:s'),
                    'updated_at' => now(),
                ]);

            if ($atualizadas > 0) {
                DB::table('lancamentos_financeiros')->insertOrIgnore([
                    'uid' => (string) Str::uuid(),
                    'academia_id' => $lancamento->academiaId,
                    'tipo' => $lancamento->tipo->value,
                    'descricao' => $lancamento->descricao,
                    'valor_centavos' => $lancamento->valorCentavos,
                    'data' => $lancamento->data,
                    'mensalidade_uid' => $lancamento->mensalidadeId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            return $this->buscarMensalidade($mensalidade->academiaId, (string) $mensalidade->id)
                ?? throw new LogicException('A mensalidade paga não foi encontrada.');
        });
    }

    public function criarLancamento(LancamentoFinanceiro $lancamento): LancamentoFinanceiro
    {
        $uid = (string) Str::uuid();
        DB::table('lancamentos_financeiros')->insert([
            'uid' => $uid,
            'academia_id' => $lancamento->academiaId,
            'tipo' => $lancamento->tipo->value,
            'descricao' => $lancamento->descricao,
            'valor_centavos' => $lancamento->valorCentavos,
            'data' => $lancamento->data,
            'mensalidade_uid' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return new LancamentoFinanceiro(
            id: $uid,
            academiaId: $lancamento->academiaId,
            tipo: $lancamento->tipo,
            descricao: $lancamento->descricao,
            valorCentavos: $lancamento->valorCentavos,
            data: $lancamento->data,
        );
    }

    public function visaoGeral(int $academiaId, string $mes): VisaoFinanceira
    {
        $mesSelecionado = new DateTimeImmutable("{$mes}-01");
        $inicioGrafico = $mesSelecionado->modify('-5 months')->format('Y-m-01');
        $fimMes = $mesSelecionado->modify('last day of this month')->format('Y-m-d');
        $mesAnterior = $mesSelecionado->modify('-1 month')->format('Y-m');
        $hoje = (new DateTimeImmutable('today'))->format('Y-m-d');

        $mesesGrafico = [];
        for ($offset = 5; $offset >= 0; $offset--) {
            $mesAtual = $mesSelecionado->modify("-{$offset} months");
            $mesesGrafico[$mesAtual->format('Y-m')] = [
                'month' => (int) $mesAtual->format('n'),
                'income' => 0,
                'expense' => 0,
            ];
        }

        foreach (
            DB::table('lancamentos_financeiros')
                ->where('academia_id', $academiaId)
                ->whereBetween('data', [$inicioGrafico, $fimMes])
                ->get(['tipo', 'valor_centavos', 'data']) as $registro
        ) {
            $competencia = substr($registro->data, 0, 7);
            if (isset($mesesGrafico[$competencia])) {
                $mesesGrafico[$competencia][$registro->tipo] += (int) $registro->valor_centavos;
            }
        }

        $lancamentosMes = $mesesGrafico[$mes] ?? ['income' => 0, 'expense' => 0];
        $lancamentosAnterior = $mesesGrafico[$mesAnterior] ?? ['income' => 0, 'expense' => 0];
        $mensalidades = DB::table('mensalidades_financeiras')
            ->where('academia_id', $academiaId)
            ->whereIn('competencia', [$mes, $mesAnterior])
            ->orderBy('data_vencimento')
            ->get();
        $mensalidadesDoMes = $mensalidades->where('competencia', $mes)->values();
        $mensalidadesDoMesAnterior = $mensalidades->where('competencia', $mesAnterior)->values();
        $valoresEmAberto = $this->valoresEmAberto($mensalidadesDoMes, $hoje);
        $abertoAnterior = $this->valoresEmAberto(
            $mensalidadesDoMesAnterior,
            $hoje,
        );
        $receitaCentavos = $lancamentosMes['income'];
        $despesaCentavos = $lancamentosMes['expense'];

        $indicadores = [
            [
                'id' => 'received',
                'label' => 'Recebido',
                'amount' => $this->reais($receitaCentavos),
                'variationPercent' => $this->variacao($receitaCentavos, $lancamentosAnterior['income']),
                'tone' => 'positive',
            ],
            [
                'id' => 'receivable',
                'label' => 'A receber',
                'amount' => $this->reais($valoresEmAberto['receivable']),
                'variationPercent' => $this->variacao($valoresEmAberto['receivable'], $abertoAnterior['receivable']),
                'tone' => 'warning',
            ],
            [
                'id' => 'overdue',
                'label' => 'Em atraso',
                'amount' => $this->reais($valoresEmAberto['overdue']),
                'variationPercent' => $this->variacao($valoresEmAberto['overdue'], $abertoAnterior['overdue']),
                'tone' => 'danger',
            ],
        ];
        $barras = array_map(static fn (array $mesBarra): array => [
            'month' => $mesBarra['month'],
            'revenue' => $mesBarra['income'] / 100,
            'expense' => $mesBarra['expense'] / 100,
        ], array_values($mesesGrafico));
        $mensalidadesApi = $mensalidadesDoMes
            ->map(fn (stdClass $registro): array => $this->mensalidadeParaApi($registro, $hoje))
            ->all();

        $opcoesMeses = [];
        for ($offset = 11; $offset >= 0; $offset--) {
            $opcoesMeses[] = $this->opcaoMes($mesSelecionado->modify("-{$offset} months"));
        }

        return new VisaoFinanceira(
            monthId: $mes,
            months: $opcoesMeses,
            kpis: $indicadores,
            bars: $barras,
            summary: [
                'revenue' => $this->reais($receitaCentavos),
                'expense' => $this->reais($despesaCentavos),
                'balance' => $this->reais($receitaCentavos - $despesaCentavos),
            ],
            tuitions: $mensalidadesApi,
        );
    }

    private function mensalidade(stdClass $registro): Mensalidade
    {
        return new Mensalidade(
            id: $registro->uid,
            academiaId: (int) $registro->academia_id,
            alunoId: $registro->aluno_uid,
            alunoNome: $registro->aluno_nome,
            competencia: $registro->competencia,
            dataVencimento: $registro->data_vencimento,
            valorCentavos: (int) $registro->valor_centavos,
            formaPagamento: FormaPagamento::from($registro->forma_pagamento),
            status: StatusMensalidade::from($registro->status),
            pagaEm: $registro->paga_em === null ? null : new DateTimeImmutable($registro->paga_em),
            gatewayCobrancaId: $registro->gateway_cobranca_id,
        );
    }

    /** @param iterable<stdClass> $mensalidades
     * @return array{receivable: int, overdue: int}
     */
    private function valoresEmAberto(iterable $mensalidades, string $hoje): array
    {
        $valores = ['receivable' => 0, 'overdue' => 0];
        foreach ($mensalidades as $mensalidade) {
            if ($mensalidade->status !== StatusMensalidade::Pendente->value) {
                continue;
            }

            $chave = $mensalidade->data_vencimento < $hoje ? 'overdue' : 'receivable';
            $valores[$chave] += (int) $mensalidade->valor_centavos;
        }

        return $valores;
    }

    /** @return array{id: string, studentName: string, initials: string, dueDate: string, amount: float, method: string, methodLabel: string, status: string, statusLabel: string} */
    private function mensalidadeParaApi(stdClass $registro, string $hoje): array
    {
        $mensalidade = $this->mensalidade($registro);
        $status = $mensalidade->statusParaExibicao(new DateTimeImmutable($hoje));

        return [
            'id' => (string) $mensalidade->id,
            'studentName' => $mensalidade->alunoNome,
            'initials' => $this->iniciais($mensalidade->alunoNome),
            'dueDate' => $mensalidade->dataVencimento,
            'amount' => $this->reais($mensalidade->valorCentavos),
            'method' => $mensalidade->formaPagamento->value,
            'methodLabel' => $mensalidade->formaPagamento->descricao(),
            'status' => $status,
            'statusLabel' => match ($status) {
                'paid' => 'Pago',
                'overdue' => 'Atrasado',
                default => 'Pendente',
            },
        ];
    }

    private function iniciais(string $nome): string
    {
        $partes = preg_split('/\s+/', trim($nome), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $primeiro = $partes[0] ?? '';
        $ultimo = $partes === [] ? '' : $partes[array_key_last($partes)];

        return strtoupper(substr($primeiro, 0, 1).substr($ultimo, 0, 1));
    }

    private function opcaoMes(DateTimeImmutable $data): array
    {
        $nomes = [
            1 => 'Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho',
            'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro',
        ];

        return [
            'id' => $data->format('Y-m'),
            'label' => "{$nomes[(int) $data->format('n')]} de {$data->format('Y')}",
        ];
    }

    private function reais(int $centavos): float
    {
        return $centavos / 100;
    }

    private function variacao(int $atual, int $anterior): int
    {
        if ($anterior === 0) {
            return $atual === 0 ? 0 : 100;
        }

        return (int) round((($atual - $anterior) / $anterior) * 100);
    }
}
