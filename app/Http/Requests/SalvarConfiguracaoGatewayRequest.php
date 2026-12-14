<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Dominio\GatewayPagamento\Entidades\ConfiguracaoGateway;
use App\Dominio\GatewayPagamento\Entidades\FormaPagamentoGateway;
use App\Dominio\GatewayPagamento\Entidades\MetodoPagamentoConfigurado;
use App\Dominio\GatewayPagamento\Entidades\ProvedorGateway;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class SalvarConfiguracaoGatewayRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'provider' => ['present', 'nullable', Rule::enum(ProvedorGateway::class)],
            'account' => ['required', 'string', 'max:255'],
            'methods' => ['required', 'array', 'min:1', 'max:4'],
            'methods.*' => ['required', 'array:id,enabled'],
            'methods.*.id' => ['required', Rule::enum(FormaPagamentoGateway::class), 'distinct:strict'],
            'methods.*.enabled' => ['required', 'boolean'],
            'automaticCharge' => ['required', 'boolean'],
            'reminder' => ['required', 'boolean'],
        ];
    }

    public function configuracao(int $academiaId): ConfiguracaoGateway
    {
        $dados = $this->validated();

        return new ConfiguracaoGateway(
            academiaId: $academiaId,
            provedor: $dados['provider'] === null ? null : ProvedorGateway::from($dados['provider']),
            conta: trim($dados['account']),
            metodos: array_map(
                static fn (array $metodo): MetodoPagamentoConfigurado => new MetodoPagamentoConfigurado(
                    FormaPagamentoGateway::from($metodo['id']),
                    (bool) $metodo['enabled'],
                ),
                $dados['methods'],
            ),
            cobrancaAutomatica: (bool) $dados['automaticCharge'],
            lembrete: (bool) $dados['reminder'],
        );
    }
}
