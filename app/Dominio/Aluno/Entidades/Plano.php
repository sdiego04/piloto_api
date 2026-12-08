<?php

declare(strict_types=1);

namespace App\Dominio\Aluno\Entidades;

enum Plano: string
{
    case Mensal = 'mensal';
    case Trimestral = 'trimestral';
    case Semestral = 'semestral';
}
