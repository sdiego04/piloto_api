<?php

declare(strict_types=1);

namespace App\Dominio\Financeiro\Entidades;

use App\Dominio\Financeiro\Exceptions\FinanceiroInvalido;
use DateTimeImmutable;

final readonly class LancamentoFinanceiro
{
    public function __construct(
        public ?string $id,
        public int $academiaId,
        public TipoLancamento $tipo,
        public string $descricao,
        public int $valorCentavos,
        public string $data,
        public ?string $mensalidadeId = null,
    ) {
        $dataValida = DateTimeImmutable::createFromFormat('!Y-m-d', $data);
        if (
            $academiaId < 1
            || trim($descricao) === ''
            || $valorCentavos < 1
            || $dataValida === false
            || $dataValida->format('Y-m-d') !== $data
        ) {
            throw new FinanceiroInvalido('Informe tipo, descrição, data e valor válidos para o lançamento.');
        }
    }
}
