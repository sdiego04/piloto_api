<?php

namespace App\Dominio\Usuario\Infraestrutura;

use App\Dominio\ObjetoDeValor\PessoaFisica;
use App\Dominio\ObjetoDeValor\PessoaJuridica;
use App\Dominio\ObjetoDeValor\Cpf;
use App\Dominio\ObjetoDeValor\Cnpj;
use App\Dominio\ObjetoDeValor\TipoPessoa;
use App\Dominio\Usuario\Entidades\Usuario;

final class UsuarioMapper
{
    public static function toEntity($usuarioModel): Usuario
    {
        return new Usuario(
            $usuarioModel->id,
            $usuarioModel->nome,
            $usuarioModel->email,
            $usuarioModel->senha
        );
    }

    public static function toArray(Usuario $usuario): array
    {
        return [
          //  'id' => $usuario->getId(),
            'nome' => $usuario->getNome(),
            'email' => $usuario->getEmail(),
            'senha' => $usuario->getSenha()
        ];
    }

    public static function toObject(Usuario $usuario): object
    {
        return (object)[
         //   'id' => $usuario->getId(),
            'nome' => $usuario->getNome(),
            'email' => $usuario->getEmail(),
            'senha' => $usuario->getSenha()
        ];
    }

    public static function arrayToEntity(array $usuarioArray): Usuario
    {   
        if (TipoPessoa::from((string) $usuarioArray['tipo_pessoa']) === TipoPessoa::FISICA) {
            $usuario = Usuario::criarPessoaFisica(
                $usuarioArray['uid'] ?? null,
                $usuarioArray['email'] ?? null,
                new PessoaFisica(
                    new Cpf($usuarioArray['cpf'] ?? null),
                    $usuarioArray['nome'] ?? null,
                    $usuarioArray['sobrenome'] ?? null,
                    $usuarioArray['data_nascimento'] ?? null
                )
            );
        } else {
            $usuario = Usuario::criarPessoaJuridica(
                $usuarioArray['uid'] ?? null,
                $usuarioArray['email'] ?? null,
                new PessoaJuridica(
                    new Cnpj($usuarioArray['cnpj'] ?? null),
                    $usuarioArray['razao_social'] ?? null,
                    $usuarioArray['nome_fantasia'] ?? null,
                    $usuarioArray['inscricao_estadual'] ?? null
                )
            );
        }
        return $usuario;
    }

    public static function toWebResponse(Usuario $usuario): object
    {
        return (object)[
            'uid' => $usuario->getUid(),
            'nome' => $usuario->getNome(),
            'email' => $usuario->getEmail()
        ];
    }
}
