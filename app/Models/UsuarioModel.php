<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UsuarioModel extends Model
{
    protected $table = 'usuarios';
    protected $primaryKey = 'id';
    public $incrementing = true;
    
    protected $fillable = [
        'id',
        'uid',
        'tipo_pessoa',
        'email',
        'cpf',
        'nome',
        'sobrenome',
        'data_nascimento',
        'cnpj',
        'razao_social',
        'nome_fantasia',
        'inscricao_estadual'
    ];

    protected $casts = [
        'data_nascimento' => 'date',
    ];  


}
