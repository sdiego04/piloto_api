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
    private const CPFS = [
        '11144477735',
        '80000000167', '80000000248', '80000000329', '80000000400', '80000000590',
        '80000000671', '80000000752', '80000000833', '80000000914', '80000001058',
        '80000001139', '80000001210', '80000001309', '80000001481', '80000001562',
        '80000001643', '80000001724', '80000001805', '80000001996',
    ];

    protected function semear(): void
    {
        $academiaId = $this->academiaId();
        DB::transaction(function () use ($academiaId): void {
            $faixas = Faixa::cases();
            $planos = Plano::cases();
            foreach (self::CPFS as $indice => $cpf) {
                $email = $indice === 0 ? 'aluno.seed@example.com' : sprintf('aluno%02d.seed@example.com', $indice);
                $nome = $indice === 0 ? 'Aluno Exemplo' : sprintf('Aluno Exemplo %02d', $indice);
                $existente = DB::table('alunos')->where('academia_id', $academiaId)->where('email', $email)->first();
                if ($existente !== null) {
                    if ($existente->cpf !== $cpf) {
                        throw new RuntimeException('O e-mail do aluno de exemplo já está associado a outro CPF.');
                    }

                    continue;
                }

                app(AlunoApplicationService::class)->cadastrar($academiaId, new AlunoInput(
                    nomeCompleto: $nome,
                    cpf: $cpf,
                    dataNascimento: '2000-01-01',
                    email: $email,
                    telefone: '11999999999',
                    endereco: new Endereco('01310-100', 'Avenida Paulista', '1000', 'São Paulo'),
                    nomeEmergencia: 'Contato Exemplo',
                    telefoneEmergencia: '11988888888',
                    plano: $planos[$indice % count($planos)],
                    nomeTurma: 'Adulto',
                    faixa: $faixas[$indice % count($faixas)],
                    dataInicio: '2025-01-01',
                    diaVencimento: 10,
                    notasLesao: '',
                    certificadoMedico: false,
                ));
            }
        });
    }
}
