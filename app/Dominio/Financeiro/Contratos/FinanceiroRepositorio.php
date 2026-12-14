<?php

declare(strict_types=1);

namespace App\Dominio\Financeiro\Contratos;

use App\Dominio\Financeiro\DTOS\VisaoFinanceira;
use App\Dominio\Financeiro\Entidades\LancamentoFinanceiro;
use App\Dominio\Financeiro\Entidades\Mensalidade;

interface FinanceiroRepositorio
{
    public function mensalidadeExiste(int $academiaId, string $alunoId, string $competencia): bool;

    public function salvarMensalidade(Mensalidade $mensalidade): Mensalidade;

    public function buscarMensalidade(int $academiaId, string $id): ?Mensalidade;

    public function registrarPagamento(Mensalidade $mensalidade, LancamentoFinanceiro $lancamento): Mensalidade;

    public function criarLancamento(LancamentoFinanceiro $lancamento): LancamentoFinanceiro;

    public function visaoGeral(int $academiaId, string $mes): VisaoFinanceira;
}
