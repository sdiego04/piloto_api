<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Dominio\Financeiro\Entidades\LancamentoFinanceiro;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin LancamentoFinanceiro */
final class LancamentoFinanceiroResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'type' => $this->tipo->value,
            'description' => $this->descricao,
            'amount' => $this->valorCentavos / 100,
            'date' => $this->data,
        ];
    }
}
