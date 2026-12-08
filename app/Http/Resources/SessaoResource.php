<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Dominio\Autenticacao\DTOS\Sessao;
use App\Dominio\Autenticacao\Servicos\AutenticacaoService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Sessao */
final class SessaoResource extends JsonResource
{
    public static $wrap = 'dados';

    public function toArray(Request $request): array
    {
        return [
            'access_token' => $this->accessToken,
            'access_token_expires_in' => AutenticacaoService::ACCESS_SECONDS,
            'refresh_token' => $this->refreshToken,
            'refresh_token_expires_in' => AutenticacaoService::REFRESH_SECONDS,
            'token_type' => 'Bearer',
            'usuarioId' => $this->usuario->id,
            'email' => $this->usuario->email,
            'nome' => $this->usuario->nome,
            'administrador' => $this->usuario->administrador,
        ];
    }
}
