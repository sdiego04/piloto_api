<?php

declare(strict_types=1);

namespace App\Dominio\Turma\Infraestrutura;

use Illuminate\Database\Eloquent\Model;

final class TurmaModel extends Model
{
    protected $table = 'turmas';

    protected $guarded = [];

    protected function casts(): array
    {
        return ['academia_id' => 'integer'];
    }
}
