<?php

declare(strict_types=1);

namespace App\Dominio\Financeiro\Entidades;

use App\Dominio\Financeiro\Exceptions\FinanceiroInvalido;
use DateTimeImmutable;

final readonly class Mensalidade
{
    public function __construct(
        public ?string $id,
        public int $academiaId,
        public string $alunoId,
        public string $alunoNome,
        public string $competencia,
        public string $dataVencimento,
        public int $valorCentavos,
        public FormaPagamento $formaPagamento,
        public StatusMensalidade $status = StatusMensalidade::Pendente,
        public ?DateTimeImmutable $pagaEm = null,
        public ?string $gatewayCobrancaId = null,
    ) {
        $competenciaValida = DateTimeImmutable::createFromFormat('!Y-m', $competencia);
        $vencimentoValido = DateTimeImmutable::createFromFormat('!Y-m-d', $dataVencimento);
        if (
            $academiaId < 1
            || trim($alunoId) === ''
            || trim($alunoNome) === ''
            || $competenciaValida === false
            || $competenciaValida->format('Y-m') !== $competencia
            || $vencimentoValido === false
            || $vencimentoValido->format('Y-m-d') !== $dataVencimento
            || $valorCentavos < 1
        ) {
            throw new FinanceiroInvalido('Informe aluno, competência, vencimento e valor válidos para a mensalidade.');
        }
        if (($status === StatusMensalidade::Paga) !== ($pagaEm !== null)) {
            throw new FinanceiroInvalido('O status da mensalidade e a data de pagamento são inconsistentes.');
        }
    }

    public function confirmarPagamento(DateTimeImmutable $pagaEm, FormaPagamento $formaPagamento): self
    {
        if ($this->status === StatusMensalidade::Cancelada) {
            throw new FinanceiroInvalido('Uma mensalidade cancelada não pode ser paga.');
        }
        if ($this->status === StatusMensalidade::Paga) {
            return $this;
        }

        return new self(
            id: $this->id,
            academiaId: $this->academiaId,
            alunoId: $this->alunoId,
            alunoNome: $this->alunoNome,
            competencia: $this->competencia,
            dataVencimento: $this->dataVencimento,
            valorCentavos: $this->valorCentavos,
            formaPagamento: $formaPagamento,
            status: StatusMensalidade::Paga,
            pagaEm: $pagaEm,
            gatewayCobrancaId: $this->gatewayCobrancaId,
        );
    }

    public function statusParaExibicao(DateTimeImmutable $hoje): string
    {
        if (
            $this->status === StatusMensalidade::Pendente
            && $this->dataVencimento < $hoje->format('Y-m-d')
        ) {
            return 'overdue';
        }

        return $this->status->value;
    }
}
