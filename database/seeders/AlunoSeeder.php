<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Dominio\Aluno\DTOS\AlunoInput;
use App\Dominio\Aluno\Entidades\Faixa;
use App\Dominio\Aluno\Entidades\Plano;
use App\Dominio\Aluno\ObjetoDeValor\Endereco;
use App\Dominio\Aluno\Servicos\AlunoApplicationService;
use Illuminate\Support\Facades\DB;
use RuntimeException;

final class AlunoSeeder extends SeederDeExemplo
{
    protected function semear(): void
    {
        $academiaId = $this->academiaId();
        $email = 'aluno.seed@example.com';
        $cpf = '11144477735';
        $existente = DB::table('alunos')->where('academia_id', $academiaId)->where('email', $email)->first();
        if ($existente !== null) {
            if ($existente->cpf !== $cpf) {
                throw new RuntimeException('O e-mail do aluno de exemplo já está associado a outro CPF.');
            }

            return;
        }

        app(AlunoApplicationService::class)->cadastrar($academiaId, new AlunoInput(
            nomeCompleto: 'Aluno Exemplo',
            cpf: $cpf,
            dataNascimento: '2000-01-01',
            email: $email,
            telefone: '11999999999',
            endereco: new Endereco('01310-100', 'Avenida Paulista', '1000', 'São Paulo'),
            nomeEmergencia: 'Contato Exemplo',
            telefoneEmergencia: '11988888888',
            plano: Plano::Mensal,
            nomeTurma: 'Adulto',
            faixa: Faixa::Branca,
            dataInicio: '2025-01-01',
            diaVencimento: 10,
            notasLesao: '',
            certificadoMedico: false,
        ));
    }
}
