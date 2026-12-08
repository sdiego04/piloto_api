<?php

declare(strict_types=1);

namespace App\Dominio\Contrato\Servicos;

use App\Dominio\Contrato\Contratos\ModelosContratoRepositorio;

final readonly class ModelosContratoService
{
    public const PADRAO_ID = 'padrao';

    public const PADRAO_NOME = 'Modelo padrão — rascunho';

    public const PADRAO_CONTEUDO = "RASCUNHO — REVISÃO JURÍDICA NECESSÁRIA\n\nIdentificação da academia, do aluno e, quando aplicável, do responsável legal.\n\nDescreva as condições da matrícula, pagamentos, duração, cancelamento e demais cláusulas aplicáveis antes de utilizar este documento.";

    public function __construct(private ModelosContratoRepositorio $modelos) {}

    /** @return list<array{id: string, nome: string, conteudo: string, padrao: bool}> */
    public function listar(int $academiaId): array
    {
        return [
            ['id' => self::PADRAO_ID, 'nome' => self::PADRAO_NOME, 'conteudo' => self::PADRAO_CONTEUDO, 'padrao' => true],
            ...$this->modelos->listar($academiaId),
        ];
    }

    /** @return array{id: string, nome: string, conteudo: string, padrao: bool}|null */
    public function buscar(int $academiaId, string $id): ?array
    {
        if ($id === self::PADRAO_ID) {
            return ['id' => $id, 'nome' => self::PADRAO_NOME, 'conteudo' => self::PADRAO_CONTEUDO, 'padrao' => true];
        }

        return $this->modelos->buscar($academiaId, $id);
    }

    /** @return array{id: string, nome: string, conteudo: string, padrao: bool} */
    public function criar(int $academiaId, string $nome, string $conteudo): array
    {
        return $this->modelos->criar($academiaId, $nome, $conteudo);
    }

    /** @return array{id: string, nome: string, conteudo: string, padrao: bool}|null */
    public function atualizar(int $academiaId, string $id, string $nome, string $conteudo): ?array
    {
        return $this->modelos->atualizar($academiaId, $id, $nome, $conteudo);
    }

    public function excluir(int $academiaId, string $id): bool
    {
        return $this->modelos->excluir($academiaId, $id);
    }
}
