<?php

declare(strict_types=1);

namespace App\Dominio\Turma\Entidades;

enum NivelTurma: string
{
    case Iniciante = 'beginner';
    case Infantil = 'kids';
    case Avancado = 'advanced';
}
