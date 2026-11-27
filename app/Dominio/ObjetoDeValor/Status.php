<?php

namespace App\Dominio\ObjetoDeValor;

enum Status: string
{
    case ATIVO     = '0';
    case INATIVO   = '1';
    case PENDENTE  = '2';
    case CANCELADO = '3';
    case BLOQUEADO = '4';
    case SUSPENSO  = '5';
    case EXCLUIDO  = '6';
}