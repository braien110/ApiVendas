<?php

namespace Vendas\Api\Middleware;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use UnexpectedValueException;

class VerifyAuth
{
    private string $key;

    public function __construct()
    {
        $this->key = $_ENV['JWT_SECRET'];
    }

    public function processaRequisicao(string $token): object
    {
        $dados = JWT::decode(
            $token,
            new key($this->key, 'HS256')
        );

        if(!isset($dados->sub, $dados->exp)){
            throw new UnexpectedValueException('Token valido');
        }

        return $dados;

    }
}
