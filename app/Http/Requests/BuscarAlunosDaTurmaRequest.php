<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class BuscarAlunosDaTurmaRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $nome = $this->input('nome');
        if (is_string($nome)) {
            $this->merge(['nome' => trim($nome)]);
        }
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'min:2', 'max:100'],
            'turmaId' => ['sometimes', 'uuid'],
        ];
    }
}
