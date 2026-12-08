<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Dominio\Aluno\DTOS\AlunoInput;
use App\Dominio\Aluno\Entidades\Faixa;
use App\Dominio\Aluno\Entidades\Plano;
use App\Dominio\Aluno\ObjetoDeValor\Endereco;
use App\Dominio\ObjetoDeValor\Cpf;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use InvalidArgumentException;

final class SalvarAlunoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $dados = [];
        foreach (['cpf', 'telefone', 'telefoneEmergencia'] as $campo) {
            $valor = $this->input($campo);
            if (is_string($valor)) {
                $dados[$campo] = preg_replace('/\D/', '', $valor);
            }
        }
        if (is_string($this->input('email'))) {
            $dados['email'] = mb_strtolower(trim($this->input('email')));
        }
        $this->merge($dados);
    }

    public function rules(): array
    {
        return [
            'nomeCompleto' => ['required', 'string', 'max:255'],
            'cpf' => ['required', 'string', function (string $attribute, mixed $value, Closure $fail): void {
                if (! is_string($value)) {
                    return;
                }
                try {
                    new Cpf($value);
                } catch (InvalidArgumentException) {
                    $fail('Informe um CPF válido.');
                }
            }],
            'dataNascimento' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'email' => ['required', 'email', 'max:255'],
            'telefone' => ['required', 'string', 'regex:/^\d{10,11}$/'],
            'cep' => ['nullable', 'string', 'regex:/^\d{5}-?\d{3}$/'],
            'rua' => ['nullable', 'string', 'max:255'],
            'numero' => ['nullable', 'string', 'max:255'],
            'cidade' => ['nullable', 'string', 'max:255'],
            'nomeEmergencia' => ['required', 'string', 'max:255'],
            'telefoneEmergencia' => ['required', 'string', 'regex:/^\d{10,11}$/'],
            'plano' => ['required', Rule::enum(Plano::class)],
            'nomeTurma' => ['required', 'string', 'max:255'],
            'faixa' => ['required', Rule::enum(Faixa::class)],
            'dataInicio' => ['required', 'date_format:Y-m-d'],
            'diaVencimento' => ['required', 'integer', 'min:1', 'max:31'],
            'notasLesao' => ['nullable', 'string'],
            'certificadoMedico' => ['required', 'boolean'],
        ];
    }

    public function inputDto(): AlunoInput
    {
        $dados = $this->validated();

        return new AlunoInput(
            nomeCompleto: trim($dados['nomeCompleto']),
            cpf: $dados['cpf'],
            dataNascimento: $dados['dataNascimento'],
            email: $dados['email'],
            telefone: $dados['telefone'],
            endereco: new Endereco($dados['cep'] ?? '', $dados['rua'] ?? '', $dados['numero'] ?? '', $dados['cidade'] ?? ''),
            nomeEmergencia: trim($dados['nomeEmergencia']),
            telefoneEmergencia: $dados['telefoneEmergencia'],
            plano: Plano::from($dados['plano']),
            nomeTurma: trim($dados['nomeTurma']),
            faixa: Faixa::from($dados['faixa']),
            dataInicio: $dados['dataInicio'],
            diaVencimento: (int) $dados['diaVencimento'],
            notasLesao: trim($dados['notasLesao'] ?? ''),
            certificadoMedico: (bool) $dados['certificadoMedico'],
        );
    }
}
