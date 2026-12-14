<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Dominio\Financeiro\Entidades\Mensalidade;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Mensalidade */
final class MensalidadeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'studentId' => $this->alunoId,
            'studentName' => $this->alunoNome,
            'competence' => $this->competencia,
            'dueDate' => $this->dataVencimento,
            'amount' => $this->valorCentavos / 100,
            'method' => $this->formaPagamento->value,
            'status' => $this->status->value,
            'paidAt' => $this->pagaEm?->format(DATE_ATOM),
            'gatewayChargeId' => $this->gatewayCobrancaId,
        ];
    }
}
