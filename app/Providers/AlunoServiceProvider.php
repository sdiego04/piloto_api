<?php

declare(strict_types=1);

namespace App\Providers;

use App\Dominio\Aluno\Application\Consultas\AlunosDaTurma;
use App\Dominio\Aluno\Contratos\AlunoRepositorio;
use App\Dominio\Aluno\Contratos\GraduacaoRepositorio;
use App\Dominio\Aluno\Contratos\TransacaoAluno;
use App\Dominio\Aluno\Infraestrutura\AlunoRepository;
use App\Dominio\Aluno\Infraestrutura\GraduacaoRepository;
use App\Dominio\Aluno\Infraestrutura\TransacaoAlunoDB;
use Illuminate\Support\ServiceProvider;

final class AlunoServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(AlunoRepositorio::class, AlunoRepository::class);
        $this->app->bind(AlunosDaTurma::class, AlunoRepository::class);
        $this->app->bind(GraduacaoRepositorio::class, GraduacaoRepository::class);
        $this->app->bind(TransacaoAluno::class, TransacaoAlunoDB::class);
    }
}
