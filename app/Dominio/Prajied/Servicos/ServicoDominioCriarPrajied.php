<?php

namespace App\Dominio\Prajied\Servicos;

use App\Dominio\Prajied\Contratos\RepositorioPrajied;
use App\Dominio\Prajied\Entidades\Prajied;

class ServicoDominioCriarPrajied
{
    public function __construct(
        private RepositorioPrajied $repositorio
    ) {}

    public function executar(
        string $nome,
        string $corHex,
        ?string $corSecundariaHex = null
    ): Prajied {
        if ($this->repositorio->existeNome($nome)) {
            throw new \DomainException("Já existe uma prajied com o nome '{$nome}'");
        }

        $totalPrajied = $this->repositorio->contar();
        $prajied = Prajied::criar($nome, $corHex, $corSecundariaHex);

        $this->repositorio->salvar($prajied);

        return $prajied;
    }
}
