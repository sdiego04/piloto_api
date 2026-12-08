<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Dominio\Aluno\DTOS\GraduacaoInput;
use App\Dominio\Aluno\Entidades\Faixa;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class RegistrarGraduacaoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'faixa' => ['required', Rule::enum(Faixa::class)],
            'grau' => ['nullable', 'integer', 'min:0', 'max:2147483647'],
            'data' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'observacoes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function inputDto(): GraduacaoInput
    {
        $dados = $this->validated();

        return new GraduacaoInput(
            Faixa::from($dados['faixa']),
            isset($dados['grau']) ? (int) $dados['grau'] : null,
            $dados['data'],
            isset($dados['observacoes']) ? trim($dados['observacoes']) : null,
        );
    }
}
