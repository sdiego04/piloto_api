<?php

declare(strict_types=1);

namespace App\Dominio\Autenticacao\Servicos;

use App\Dominio\Autenticacao\Contratos\RepositorioAutenticacao;
use App\Dominio\Autenticacao\DTOS\Sessao;
use App\Dominio\Usuario\Application\IdentidadeUsuario;
use App\Dominio\Usuario\Application\UsuarioAutenticado;
use DateTimeImmutable;
use DateTimeZone;

final readonly class AutenticacaoService
{
    public const ACCESS_SECONDS = 900;

    public const REFRESH_SECONDS = 604800;

    public function __construct(
        private RepositorioAutenticacao $autenticacoes,
        private IdentidadeUsuario $usuarios,
    ) {}

    public function criarCredencial(int $usuarioId, string $senha): void
    {
        $this->autenticacoes->criar($usuarioId, password_hash($senha, PASSWORD_DEFAULT));
    }

    public function login(string $email, string $senha): ?Sessao
    {
        $usuario = $this->usuarios->buscarPorEmail($email);
        $hash = $usuario === null ? null : $this->autenticacoes->senhaHash($usuario->id);
        if ($hash === null || ! password_verify($senha, $hash) || $usuario?->academiaId === null) {
            return null;
        }

        [$sessao, $agora] = $this->gerarSessao($usuario);
        $this->autenticacoes->iniciar(
            $usuario->id,
            hash('sha256', $sessao->accessToken),
            $agora->modify('+'.self::ACCESS_SECONDS.' seconds'),
            hash('sha256', $sessao->refreshToken),
            $agora->modify('+'.self::REFRESH_SECONDS.' seconds'),
        );

        return $sessao;
    }

    public function identificar(string $token): ?UsuarioAutenticado
    {
        $usuarioId = $this->autenticacoes->usuarioPorToken(hash('sha256', $token), $this->agora());
        $usuario = $usuarioId === null ? null : $this->usuarios->buscarPorId($usuarioId);

        return $usuario?->academiaId === null ? null : $usuario;
    }

    public function renovar(string $refresh): ?Sessao
    {
        $agora = $this->agora();
        $hashAnterior = hash('sha256', $refresh);
        $usuarioId = $this->autenticacoes->usuarioPorRefresh($hashAnterior, $agora);
        $usuario = $usuarioId === null ? null : $this->usuarios->buscarPorId($usuarioId);
        if ($usuario?->academiaId === null) {
            return null;
        }

        [$sessao] = $this->gerarSessao($usuario);
        $renovado = $this->autenticacoes->renovar(
            $usuario->id,
            $hashAnterior,
            $agora,
            hash('sha256', $sessao->accessToken),
            $agora->modify('+'.self::ACCESS_SECONDS.' seconds'),
            hash('sha256', $sessao->refreshToken),
            $agora->modify('+'.self::REFRESH_SECONDS.' seconds'),
        );

        return $renovado ? $sessao : null;
    }

    public function logout(?string $token, ?string $refresh): bool
    {
        if ($token !== null && $this->identificar($token) !== null) {
            $this->autenticacoes->encerrar(hash('sha256', $token));

            return true;
        }

        return $refresh !== null
            && $this->autenticacoes->encerrarPorRefresh(hash('sha256', $refresh), $this->agora());
    }

    /** @return array{Sessao, DateTimeImmutable} */
    private function gerarSessao(UsuarioAutenticado $usuario): array
    {
        return [new Sessao(bin2hex(random_bytes(32)), bin2hex(random_bytes(32)), $usuario), $this->agora()];
    }

    private function agora(): DateTimeImmutable
    {
        return new DateTimeImmutable('now', new DateTimeZone('UTC'));
    }
}
