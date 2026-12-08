<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Dominio\Aluno\Entidades\Graduacao;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Graduacao */
final class GraduacaoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'faixa' => $this->faixa->value,
            'grau' => $this->grau,
            'data' => $this->data,
            'observacoes' => $this->observacoes,
            'origem' => $this->origem,
        ];
    }
}
