<?php

namespace Vendas\Api\Middleware;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use UnexpectedValueException;

class VerifyAuth
{
    private string $key;
    private \PDO $pdo;

    public function __construct(\PDO $pdo)
    {
        $this->key = $_ENV['JWT_SECRET'];
        $this->pdo = $pdo;
    }

    public function processaRequisicao(string $token): object
    {
        $dados = JWT::decode(
            $token,
            new Key($this->key, 'HS256')
        );

        if (
            !isset($dados->sub, $dados->exp) ||
            !is_string($dados->sub) ||
            !ctype_digit($dados->sub)
        ) {
            throw new UnexpectedValueException('Token inválido');
        }

        $stmt = $this->pdo->prepare('SELECT 1 FROM tokens_revogados WHERE token_hash = ?');
        $stmt->execute([hash('sha256', $token)]);
        if ($stmt->fetchColumn() !== false) {
            throw new UnexpectedValueException('Token revogado');
        }

        return $dados;

    }
}
