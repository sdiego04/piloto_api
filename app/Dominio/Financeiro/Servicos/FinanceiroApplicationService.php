<?php

declare(strict_types=1);

namespace App\Dominio\Financeiro\Servicos;

use App\Dominio\Aluno\Application\Consultas\AlunosDaTurma;
use App\Dominio\Financeiro\Contratos\FinanceiroRepositorio;
use App\Dominio\Financeiro\DTOS\NovaMensalidade;
use App\Dominio\Financeiro\DTOS\NovoLancamentoFinanceiro;
use App\Dominio\Financeiro\DTOS\VisaoFinanceira;
use App\Dominio\Financeiro\Entidades\FormaPagamento;
use App\Dominio\Financeiro\Entidades\LancamentoFinanceiro;
use App\Dominio\Financeiro\Entidades\Mensalidade;
use App\Dominio\Financeiro\Entidades\StatusMensalidade;
use App\Dominio\Financeiro\Entidades\TipoLancamento;
use App\Dominio\Financeiro\Exceptions\FinanceiroInvalido;
use DateTimeImmutable;

final readonly class FinanceiroApplicationService
{
    public function __construct(
        private FinanceiroRepositorio $financeiro,
        private AlunosDaTurma $alunos,
    ) {}

    public function visaoGeral(int $academiaId, ?string $mes = null): VisaoFinanceira
    {
        $mes ??= (new DateTimeImmutable('first day of this month'))->format('Y-m');
        $data = DateTimeImmutable::createFromFormat('!Y-m', $mes);
        if ($data === false || $data->format('Y-m') !== $mes) {
            throw new FinanceiroInvalido('Informe o mês no formato AAAA-MM.');
        }

        return $this->financeiro->visaoGeral($academiaId, $mes);
    }

    public function criarMensalidade(int $academiaId, NovaMensalidade $input): Mensalidade
    {
        $alunos = $this->alunos->buscarPorIds($academiaId, [$input->alunoId]);
        if (count($alunos) !== 1) {
            throw new FinanceiroInvalido('O aluno não pertence a esta academia.');
        }
        if ($this->financeiro->mensalidadeExiste($academiaId, $input->alunoId, $input->competencia)) {
            throw new FinanceiroInvalido('Já existe uma mensalidade deste aluno para a competência informada.');
        }

        return $this->financeiro->salvarMensalidade(new Mensalidade(
            id: null,
            academiaId: $academiaId,
            alunoId: $input->alunoId,
            alunoNome: $alunos[0]->nome,
            competencia: $input->competencia,
            dataVencimento: $input->dataVencimento,
            valorCentavos: $input->valorCentavos,
            formaPagamento: $input->formaPagamento,
        ));
    }

    public function registrarPagamentoEmDinheiro(
        int $academiaId,
        string $mensalidadeId,
        string $dataPagamento,
    ): ?Mensalidade {
        $mensalidade = $this->financeiro->buscarMensalidade($academiaId, $mensalidadeId);
        if ($mensalidade === null) {
            return null;
        }
        if ($mensalidade->status === StatusMensalidade::Paga) {
            return $mensalidade;
        }

        $pagaEm = new DateTimeImmutable($dataPagamento);
        $mensalidadePaga = $mensalidade->confirmarPagamento($pagaEm, FormaPagamento::Dinheiro);
        $lancamento = new LancamentoFinanceiro(
            id: null,
            academiaId: $academiaId,
            tipo: TipoLancamento::Receita,
            descricao: "Mensalidade de {$mensalidade->alunoNome}",
            valorCentavos: $mensalidade->valorCentavos,
            data: $pagaEm->format('Y-m-d'),
            mensalidadeId: $mensalidadeId,
        );

        return $this->financeiro->registrarPagamento($mensalidadePaga, $lancamento);
    }

    public function criarLancamento(int $academiaId, NovoLancamentoFinanceiro $input): LancamentoFinanceiro
    {
        return $this->financeiro->criarLancamento(new LancamentoFinanceiro(
            id: null,
            academiaId: $academiaId,
            tipo: $input->tipo,
            descricao: trim($input->descricao),
            valorCentavos: $input->valorCentavos,
            data: $input->data,
        ));
    }
}
