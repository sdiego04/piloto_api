<?php

declare(strict_types=1);

namespace App\Dominio\Financeiro\Entidades;

enum FormaPagamento: string
{
    case Pix = 'pix';
    case Cartao = 'card';
    case Boleto = 'boleto';
    case Dinheiro = 'cash';

    public function descricao(): string
    {
        return match ($this) {
            self::Pix => 'Pix',
            self::Cartao => 'Cartão',
            self::Boleto => 'Boleto',
            self::Dinheiro => 'Dinheiro',
        };
    }
}
