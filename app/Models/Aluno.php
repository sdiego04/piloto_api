<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Aluno extends Model
{
    use HasFactory;

    protected $table = 'alunos';

    protected $fillable = [
        'uid',
        'nome_completo',
        'cpf',
        'data_nascimento',
        'email',
        'telefone',
        'cep',
        'rua',
        'numero',
        'cidade',
        'nome_emergencia',
        'telefone_emergencia',
        'plano',
        'nome_turma',
        'faixa',
        'nivel',
        'status',
        'data_inicio',
        'dia_vencimento',
        'notas_lesao',
        'certificado_medico',
        'data_ultimo_treinamento',
    ];

    protected $casts = [
        'certificado_medico' => 'boolean',
        'data_nascimento' => 'date',
        'data_inicio' => 'date',
        'data_ultimo_treinamento' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $hidden = [];

    public $timestamps = true;
}
