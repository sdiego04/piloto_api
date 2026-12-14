<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class ReceberMensalidadeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'dataPagamento' => ['sometimes', 'date_format:Y-m-d'],
        ];
    }

    public function dataPagamento(): string
    {
        return $this->validated('dataPagamento', now()->toDateString());
    }
}
