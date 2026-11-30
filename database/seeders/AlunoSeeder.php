<?php

namespace Database\Seeders;

use App\Dominio\ObjetoDeValor\Uid;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AlunoSeeder extends Seeder
{
    /**
     * Alunos de demonstração alinhados à listagem da feature students.
     * CPF e telefone passam na validação dos value objects do domínio.
     */
    public function run(): void
    {
        $ruas = ['Rua Augusta', 'Avenida Paulista', 'Rua da Consolação', 'Rua Harmonia'];
        $cidades = ['São Paulo - SP', 'Guarulhos - SP', 'Osasco - SP', 'Santo André - SP'];
        $contatos = ['Ana', 'Carlos', 'Juliana', 'Paulo'];

        foreach ($this->alunos() as $indice => $aluno) {
            $nivel = $this->nivel($aluno['faixa']);
            $sobrenome = explode(' ', $aluno['nome']) ;
            $sobrenome = $sobrenome[count($sobrenome) - 1];
            $email = $this->email($aluno['nome']);
            $existente = DB::table('alunos')->where('email', $email)->value('uid');
            $uid = is_string($existente) && Uid::valido($existente) ? $existente : (string) Uid::gerar();

            DB::table('alunos')->updateOrInsert(
                ['email' => $email],
                [
                    'uid' => $uid,
                    'nome_completo' => $aluno['nome'],
                    'cpf' => $this->cpf($indice + 1),
                    'data_nascimento' => $aluno['nascimento'],
                    'email' => $this->email($aluno['nome']),
                    'telefone' => $aluno['telefone'] ?? $this->telefone($indice),
                    'cep' => str_pad((string) ((13_010_100 + $indice * 17) % 100_000_000), 8, '0', STR_PAD_LEFT),
                    'rua' => $ruas[$indice % count($ruas)],
                    'numero' => (string) (120 + $indice * 9),
                    'cidade' => $aluno['cidade'] ?? $cidades[$indice % count($cidades)],
                    'nome_emergencia' => $contatos[$indice % count($contatos)] . ' ' . $sobrenome,
                    'telefone_emergencia' => '119' . str_pad((string) (70_000_000 + $indice), 8, '0', STR_PAD_LEFT),
                    'plano' => $aluno['plano'],
                    'nome_turma' => $this->turma($nivel),
                    'faixa' => $aluno['faixa'],
                    'nivel' => $nivel,
                    'status' => $aluno['status'],
                    'data_inicio' => $aluno['inicio'],
                    'dia_vencimento' => 15,
                    'notas_lesao' => $aluno['notas'],
                    'certificado_medico' => $indice % 2 === 0,
                    'data_ultimo_treinamento' => $aluno['ultimo_treino'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }

    /**
     * @return list<array{nome: string, plano: string, faixa: string, status: string, ultimo_treino: string, nascimento: string, inicio: string, cidade?: string, telefone?: string, notas: string}>
     */
    private function alunos(): array
    {
        $nomes = [
            ['Lucas Carvalho', 'mensal', 'white', 'active', '2025-03-12'],
            ['Ana Moreira', 'trimestral', 'yellow', 'active', '2025-03-11'],
            ['Rafael Silva', 'mensal', 'blue', 'active', '2025-03-10'],
            ['Juliana Pereira', 'semestral', 'purple', 'active', '2025-03-10'],
            ['Bruno Ferreira', 'mensal', 'green', 'overdue', '2025-02-28'],
            ['Carla Souza', 'trimestral', 'yellow', 'active', '2025-03-09'],
            ['Diego Nascimento', 'mensal', 'white', 'overdue', '2025-02-25'],
            ['Fernanda Lima', 'semestral', 'orange', 'active', '2025-03-08'],
            ['Gabriel Vieira', 'mensal', 'green', 'active', '2025-03-09'],
            ['Tatiane Mendes', 'trimestral', 'purple', 'active', '2025-03-07'],
            ['Pedro Almeida', 'mensal', 'white', 'active', '2025-03-06'],
            ['Camila Rocha', 'trimestral', 'yellow', 'active', '2025-03-05'],
            ['Henrique Duarte', 'mensal', 'white', 'overdue', '2025-02-20'],
            ['Larissa Gomes', 'semestral', 'yellow', 'active', '2025-03-04'],
            ['Marcos Teixeira', 'mensal', 'blue', 'active', '2025-03-06'],
            ['Beatriz Nunes', 'trimestral', 'purple', 'active', '2025-03-04'],
            ['André Pires', 'semestral', 'blue', 'active', '2025-03-03'],
            ['Patrícia Melo', 'mensal', 'purple', 'overdue', '2025-02-18'],
            ['Rodrigo Campos', 'trimestral', 'blue', 'active', '2025-03-02'],
            ['Vanessa Cruz', 'mensal', 'purple', 'active', '2025-03-01'],
            ['Felipe Aragão', 'semestral', 'blue', 'active', '2025-02-27'],
            ['Aline Barbosa', 'mensal', 'purple', 'active', '2025-02-26'],
            ['Thiago Monteiro', 'trimestral', 'blue', 'active', '2025-02-24'],
            ['Renata Figueiredo', 'mensal', 'green', 'active', '2025-03-05'],
            ['Eduardo Martins', 'semestral', 'orange', 'active', '2025-03-03'],
            ['Sabrina Lopes', 'trimestral', 'green', 'active', '2025-03-01'],
            ['Caio Ribeiro', 'mensal', 'orange', 'active', '2025-02-22'],
            ['Marina Castro', 'semestral', 'green', 'active', '2025-02-21'],
        ];

        return array_map(function (array $linha, int $indice): array {
            [$nome, $plano, $faixa, $status, $treino] = $linha;
            $aluno = [
                'nome' => $nome,
                'plano' => $plano,
                'faixa' => $faixa,
                'status' => $status,
                'ultimo_treino' => $treino,
                'nascimento' => sprintf('199%d-0%d-15', $indice % 8, ($indice % 9) + 1),
                'inicio' => sprintf('2024-0%d-10', ($indice % 8) + 1),
                'notas' => 'Mantém frequência estável e evolui bem nos treinos coletivos.',
            ];

            if ($nome === 'Rafael Silva') {
                $aluno['nascimento'] = '1995-08-12';
                $aluno['inicio'] = '2024-01-15';
                $aluno['cidade'] = 'São Paulo - SP';
                $aluno['telefone'] = '11987654321';
                $aluno['notas'] = "Aluno dedicado, tem boa evolução no clinch.\nFocar em melhorar a defesa de chutes.";
            }

            return $aluno;
        }, $nomes, array_keys($nomes));
    }

    private function nivel(string $faixa): string
    {
        return match ($faixa) {
            'white', 'yellow', 'orange' => 'beginner',
            'green', 'blue' => 'intermediate',
            'purple', 'brown', 'black' => 'advanced',
            default => 'beginner',
        };
    }

    private function turma(string $nivel): string
    {
        return match ($nivel) {
            'beginner' => 'Adulto A - 18:00',
            'advanced' => 'Adulto B - 20:00',
            default => 'Avançado - 19:00',
        };
    }

    private function cpf(int $semente): string
    {
        $base = str_pad((string) (100_000_000 + (($semente * 7919) % 800_000_000)), 9, '0', STR_PAD_LEFT);
        $numeros = array_map('intval', str_split(substr($base, 0, 9)));
        if (count(array_unique($numeros)) === 1) {
            $numeros[8] = ($numeros[8] + 1) % 10;
        }

        $primeiro = $this->digito($numeros, 9);
        $segundo = $this->digito([...$numeros, $primeiro], 10);

        return implode('', $numeros) . $primeiro . $segundo;
    }

    /**
     * @param list<int> $numeros
     */
    private function digito(array $numeros, int $tamanho): int
    {
        $soma = 0;
        for ($indice = 0; $indice < $tamanho; $indice++) {
            $soma += $numeros[$indice] * (($tamanho + 1) - $indice);
        }

        $resto = $soma % 11;

        return $resto < 2 ? 0 : 11 - $resto;
    }

    private function telefone(int $indice): string
    {
        $meio = str_pad((string) (8000 + $indice), 4, '0', STR_PAD_LEFT);
        $fim = substr((string) (1000 + $indice * 17), -4);

        return '119' . $meio . $fim;
    }

    private function email(string $nome): string
    {
        $partes = explode('-', $this->slug($nome));

        return $partes[0] . '.' . $partes[count($partes) - 1] . '@email.com';
    }

    private function slug(string $nome): string
    {
        $mapa = [
            'á' => 'a', 'à' => 'a', 'ã' => 'a', 'â' => 'a',
            'é' => 'e', 'ê' => 'e',
            'í' => 'i',
            'ó' => 'o', 'ô' => 'o', 'õ' => 'o',
            'ú' => 'u',
            'ç' => 'c',
        ];
        $ascii = strtr(mb_strtolower($nome), $mapa);

        return trim((string) preg_replace('/[^a-z]+/', '-', $ascii), '-');
    }
}
