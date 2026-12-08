<?php

declare(strict_types=1);

namespace App\Dominio\Aluno\Entidades;

enum Faixa: string
{
    case Branca = 'white';
    case Amarela = 'yellow';
    case Laranja = 'orange';
    case Verde = 'green';
    case Azul = 'blue';
    case Roxa = 'purple';
    case Marrom = 'brown';
    case Preta = 'black';

    public function nivel(): string
    {
        return match ($this) {
            self::Branca, self::Amarela => 'beginner',
            self::Azul, self::Roxa => 'intermediate',
            self::Laranja, self::Verde, self::Marrom, self::Preta => 'advanced',
        };
    }
}
