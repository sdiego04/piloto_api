<?php

namespace Tests\Unit;

use App\Dominio\ObjetoDeValor\Cnpj;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class CnpjTest extends TestCase
{
    #[DataProvider('cnpjsValidos')]
    public function test_aceita_cnpj_valido(string $valor): void
    {
        $cnpj = new Cnpj($valor);

        $this->assertTrue($cnpj->validarCnpj());
        $this->assertSame($valor, $cnpj->getCnpj());
    }

    public static function cnpjsValidos(): array
    {
        return [
            'numerico' => ['11222333000181'],
            'numerico com mascara' => ['11.222.333/0001-81'],
            'zero inicial' => ['04252011000110'],
            'alfanumerico' => ['12ABC34501DE35'],
            'alfanumerico com mascara' => ['12.ABC.345/01DE-35'],
            'minusculas' => ['12.abc.345/01de-35'],
            'espacos externos' => [' 12ABC34501DE35 '],
        ];
    }

    #[DataProvider('cnpjsInvalidos')]
    public function test_rejeita_cnpj_invalido(string $valor): void
    {
        $this->assertFalse((new Cnpj($valor))->validarCnpj());
    }

    public static function cnpjsInvalidos(): array
    {
        $casos = [
            'vazio' => [''],
            'curto' => ['12ABC34501DE3'],
            'longo' => ['12ABC34501DE350'],
            'primeiro digito incorreto' => ['12ABC34501DE45'],
            'segundo digito incorreto' => ['12ABC34501DE36'],
            'digito numerico incorreto' => ['11222333000182'],
            'letra no primeiro digito' => ['12ABC34501DEA5'],
            'letra no segundo digito' => ['12ABC34501DE3A'],
            'simbolo' => ['12@BC34501DE35'],
            'letra acentuada' => ['12'."\u{00C1}".'BC34501DE35'],
            'mascara parcial' => ['12.ABC34501DE35'],
            'mascara deslocada' => ['1.2ABC.345/01DE-35'],
            'pontuacao extra' => ['12.ABC.345/01DE-35.'],
            'espaco interno' => ['12ABC 34501DE35'],
            'quebra de linha interna' => ["12ABC345\n01DE35"],
        ];

        foreach (range(0, 9) as $digito) {
            $casos['digito repetido '.$digito] = [str_repeat((string) $digito, 14)];
        }

        return $casos;
    }
}