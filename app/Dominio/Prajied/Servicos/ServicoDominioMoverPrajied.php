<?php

namespace App\Dominio\Prajied\Servicos;

use App\Dominio\Prajied\Contratos\RepositorioPrajied;

class ServicoDominioMoverPrajied
{
    public function __construct(
        private RepositorioPrajied $repositorio
    ) {}

    public function executar(int $prajiedId, int $direcao): void
    {
        if (!in_array($direcao, [-1, 1])) {
            throw new \DomainException("Direção deve ser -1 (esquerda) ou 1 (direita)");
        }

        $prajied = $this->repositorio->obterPorId($prajiedId);

        if (!$prajied) {
            throw new \DomainException("Prajied não encontrada");
        }

        if ($direcao === -1) {
            $prajied->moverParaCima();
        } else {
            $prajied->moverParaBaixo();
        }

        $this->repositorio->atualizar($prajied);
    }
}
