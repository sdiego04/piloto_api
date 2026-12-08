<?php

use App\Providers\AcademiaServiceProvider;
use App\Providers\AlunoServiceProvider;
use App\Providers\AppServiceProvider;
use App\Providers\AutenticacaoServiceProvider;
use App\Providers\UsuarioServiceProvider;

return [
    AppServiceProvider::class,
    AlunoServiceProvider::class,
    AcademiaServiceProvider::class,
    AutenticacaoServiceProvider::class,
    UsuarioServiceProvider::class,
];
