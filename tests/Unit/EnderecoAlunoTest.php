<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Dominio\Aluno\ObjetoDeValor\Endereco;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class EnderecoAlunoTest extends TestCase
{
    public function test_normaliza_o_endereco(): void
    {
        $endereco = new Endereco('01310-100', ' Avenida Paulista ', ' 1000 ', ' São Paulo ');

        self::assertSame('01310100', $endereco->cep);
        self::assertSame('Avenida Paulista', $endereco->rua);
        self::assertSame('1000', $endereco->numero);
        self::assertSame('São Paulo', $endereco->cidade);
    }

    public function test_aceita_endereco_nao_informado(): void
    {
        $endereco = new Endereco('', '', '', '');

        self::assertSame('', $endereco->cep);
    }

    public function test_rejeita_cep_invalido(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Endereco('12345-67', '', '', '');
    }
}
