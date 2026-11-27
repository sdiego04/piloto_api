<?php

namespace App\Dominio\ObjetoDeValor;

enum TipoPessoa: string
{
    case FISICA  = '0';
    case JURIDICA = '1';
}