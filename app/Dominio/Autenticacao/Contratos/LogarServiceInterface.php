<?php

namespace App\Dominio\Autenticacao\Contratos;

interface LogarServiceInterface
{
    public function logar(string $username, string $senha);
}