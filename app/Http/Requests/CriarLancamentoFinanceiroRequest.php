<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Dominio\Financeiro\DTOS\NovoLancamentoFinanceiro;
use App\Dominio\Financeiro\Entidades\TipoLancamento;
use App\Dominio\Financeiro\ObjetoDeValor\Dinheiro;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class CriarLancamentoFinanceiroRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tipo' => ['required', Rule::enum(TipoLancamento::class)],
            'descricao' => ['required', 'string', 'max:255'],
            'valor' => ['required', 'numeric', 'min:0.01', 'max:99999999.99', 'regex:/^\d{1,8}(?:\.\d{1,2})?$/'],
            'data' => ['required', 'date_format:Y-m-d'],
        ];
    }

    public function inputDto(): NovoLancamentoFinanceiro
    {
        $dados = $this->validated();

        return new NovoLancamentoFinanceiro(
            tipo: TipoLancamento::from($dados['tipo']),
            descricao: trim($dados['descricao']),
            valorCentavos: Dinheiro::deDecimal((string) $dados['valor'])->centavos,
            data: $dados['data'],
        );
    }
}
