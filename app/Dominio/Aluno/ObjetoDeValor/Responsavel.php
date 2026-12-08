<?php

declare(strict_types=1);

namespace App\Dominio\Aluno\ObjetoDeValor;

use App\Dominio\Aluno\Exceptions\CadastroInvalido;
use App\Dominio\ObjetoDeValor\Cpf;
use InvalidArgumentException;

final readonly class Responsavel
{
    public function __construct(
        public string $nome,
        public string $cpf,
        public string $telefone,
        public string $email,
        public string $parentesco,
    ) {
        try {
            new Cpf($cpf);
        } catch (InvalidArgumentException) {
            throw new CadastroInvalido('Informe um CPF válido para o responsável.');
        }
        if (trim($nome) === '' || trim($parentesco) === '' || ! preg_match('/^\d{10,11}$/', $telefone) || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new CadastroInvalido('Informe nome, CPF, telefone, e-mail e parentesco válidos do responsável.');
        }
    }

    /** @return array{nome: string, cpf: string, telefone: string, email: string, parentesco: string} */
    public function dados(): array
    {
        return ['nome' => $this->nome, 'cpf' => $this->cpf, 'telefone' => $this->telefone, 'email' => $this->email, 'parentesco' => $this->parentesco];
    }
}
