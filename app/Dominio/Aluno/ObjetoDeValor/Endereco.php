<?php

declare(strict_types=1);

namespace App\Dominio\Aluno\ObjetoDeValor;

use InvalidArgumentException;

final readonly class Endereco
{
    public string $cep;

    public string $rua;

    public string $numero;

    public string $cidade;

    public function __construct(string $cep, string $rua, string $numero, string $cidade)
    {
        $cep = trim($cep);
        if ($cep !== '' && ! preg_match('/^\d{5}-?\d{3}$/D', $cep)) {
            throw new InvalidArgumentException('CEP inválido.');
        }

        $this->cep = str_replace('-', '', $cep);
        $this->rua = trim($rua);
        $this->numero = trim($numero);
        $this->cidade = trim($cidade);
    }
}
