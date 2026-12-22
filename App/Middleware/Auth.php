<?php

namespace Vendas\Api\Middleware; 

use Firebase\JWT\JWT;
use Firebase\JWT\Key;


class Auth
{   
    private string $key;

    public function __construct()
    {
        $this->key = $_ENV['JWT_SECRET'];
    }
    public function processaRequisicao(int $idUser): string
    {
        $payload = [
            'sub' => (string)$idUser,
            'jti' => bin2hex(random_bytes(16)),
            'iat' => time(),
            'exp' => time() + 900
        ];

        return JWT::encode(
            $payload,
            $this->key,
            'HS256'
        );
    }
}
