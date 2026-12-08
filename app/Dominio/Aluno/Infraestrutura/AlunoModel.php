<?php

declare(strict_types=1);

namespace App\Dominio\Aluno\Infraestrutura;

use Illuminate\Database\Eloquent\Model;

final class AlunoModel extends Model
{
    protected $table = 'alunos';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'certificado_medico' => 'boolean',
            'dia_vencimento' => 'integer',
            'academia_id' => 'integer',
        ];
    }
}
