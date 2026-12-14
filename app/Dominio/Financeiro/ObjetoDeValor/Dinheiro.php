<?php

declare(strict_types=1);

namespace App\Dominio\Financeiro\ObjetoDeValor;

use App\Dominio\Financeiro\Exceptions\FinanceiroInvalido;

final readonly class Dinheiro
{
    public function __construct(public int $centavos)
    {
        if ($centavos < 1) {
            throw new FinanceiroInvalido('O valor deve ser maior que zero.');
        }
    }

    public static function deDecimal(string $valor): self
    {
        if (! preg_match('/^\d{1,8}(?:\.\d{1,2})?$/', $valor)) {
            throw new FinanceiroInvalido('Informe um valor monetário com até duas casas decimais.');
        }

        [$reais, $centavos] = array_pad(explode('.', $valor, 2), 2, '');

        return new self(((int) $reais * 100) + (int) str_pad($centavos, 2, '0'));
    }

    public function emReais(): float
    {
        return $this->centavos / 100;
    }
}
