<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

final class ListarSemanaTurmasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'inicioSemana' => ['required', 'date_format:Y-m-d'],
        ];
    }

    /** @return list<callable(Validator): void> */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->has('inicioSemana')) {
                    return;
                }

                $inicio = \DateTimeImmutable::createFromFormat('!Y-m-d', $this->input('inicioSemana'));
                if ($inicio !== false && $inicio->format('N') !== '1') {
                    $validator->errors()->add('inicioSemana', 'Informe a segunda-feira da semana desejada.');
                }
            },
        ];
    }

    public function inicioSemana(): string
    {
        return $this->validated('inicioSemana');
    }
}
