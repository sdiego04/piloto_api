<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Dominio\Financeiro\DTOS\NovaMensalidade;
use App\Dominio\Financeiro\Entidades\FormaPagamento;
use App\Dominio\Financeiro\ObjetoDeValor\Dinheiro;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class CriarMensalidadeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'alunoId' => ['required', 'uuid'],
            'competencia' => ['required', 'date_format:Y-m'],
            'dataVencimento' => ['required', 'date_format:Y-m-d'],
            'valor' => ['required', 'numeric', 'min:0.01', 'max:99999999.99', 'regex:/^\d{1,8}(?:\.\d{1,2})?$/'],
            'formaPagamento' => ['required', Rule::enum(FormaPagamento::class)],
        ];
    }

    public function inputDto(): NovaMensalidade
    {
        $dados = $this->validated();

        return new NovaMensalidade(
            alunoId: $dados['alunoId'],
            competencia: $dados['competencia'],
            dataVencimento: $dados['dataVencimento'],
            valorCentavos: Dinheiro::deDecimal((string) $dados['valor'])->centavos,
            formaPagamento: FormaPagamento::from($dados['formaPagamento']),
        );
    }
}
