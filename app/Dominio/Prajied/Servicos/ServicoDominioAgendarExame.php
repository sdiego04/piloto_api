<?php

namespace App\Dominio\Prajied\Servicos;

use App\Dominio\Prajied\Contratos\RepositorioExameGraduacao;
use App\Dominio\Prajied\Contratos\RepositorioPrajied;
use App\Dominio\Prajied\Entidades\ExameGraduacao;
use DateTime;

class ServicoDominioAgendarExame
{
    public function __construct(
        private RepositorioPrajied $repositorioPrajied,
        private RepositorioExameGraduacao $repositorioExame
    ) {}

    public function executar(
        int $alunoId,
        int $prajiedAtualId,
        int $prajiedProximaId,
        string $dataExame,
        string $horaExame
    ): ExameGraduacao {
        // Validar que as prajied existem
        if (!$this->repositorioPrajied->obterPorId($prajiedAtualId)) {
            throw new \DomainException("Prajied atual não encontrada");
        }

        if (!$this->repositorioPrajied->obterPorId($prajiedProximaId)) {
            throw new \DomainException("Próxima prajied não encontrada");
        }

        // Validar data
        try {
            $data = new DateTime($dataExame);
            if ($data < new DateTime()) {
                throw new \DomainException("Data do exame não pode ser no passado");
            }
        } catch (\Exception $e) {
            throw new \DomainException("Data do exame inválida");
        }

        $exame = ExameGraduacao::criar(
            $alunoId,
            $prajiedAtualId,
            $prajiedProximaId,
            $data,
            $horaExame
        );

        $this->repositorioExame->salvar($exame);

        return $exame;
    }
}
