<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Dominio\Academia\DTOS\CadastrarAcademiaInput;
use App\Dominio\ObjetoDeValor\Cnpj;
use App\Dominio\ObjetoDeValor\Cpf;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use InvalidArgumentException;

final class CadastrarAcademiaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('email'))) {
            $this->merge(['email' => mb_strtolower(trim($this->input('email')))]);
        }
    }

    public function rules(): array
    {
        return [
            'nomeAcademia' => ['required', 'string', 'max:255'],
            'nomeUsuario' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('usuarios', 'email')],
            'tipoPessoa' => ['required', Rule::in(['fisica', 'juridica'])],
            'documento' => ['required', 'string', function (string $attribute, mixed $value, Closure $fail): void {
                if (! is_string($value)) {
                    return;
                }

                try {
                    if ($this->input('tipoPessoa') === 'fisica') {
                        new Cpf($value);
                    } elseif ($this->input('tipoPessoa') === 'juridica') {
                        new Cnpj($value);
                    }
                } catch (InvalidArgumentException) {
                    $fail('Informe um documento válido.');
                }
            }],
            'senha' => ['required', 'string', 'min:6', 'max:72'],
        ];
    }

    public function inputDto(): CadastrarAcademiaInput
    {
        $dados = $this->validated();
        $documento = $dados['tipoPessoa'] === 'fisica'
            ? (string) new Cpf($dados['documento'])
            : (string) new Cnpj($dados['documento']);

        return new CadastrarAcademiaInput(
            trim($dados['nomeAcademia']),
            trim($dados['nomeUsuario']),
            $dados['email'],
            $dados['tipoPessoa'],
            $documento,
            $dados['senha'],
        );
    }
}
