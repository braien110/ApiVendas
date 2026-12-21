<?php

namespace Vendas\Api\Controller;

use Override;
use Vendas\Api\Middleware\Auth;
use Vendas\Api\Model\UserModel;

class Login implements Controller
{
    private string $email;
    private string $password;
    private \PDO $pdo;

    public function __construct(string $email, string $password, \PDO $pdo)
    {
        $this->email = $email;
        $this->password = $password;
        $this->pdo = $pdo;
    }

    #[Override]
    public function processaRequisicao(): void
    {
        $userModel = new UserModel($this->pdo);
        $user = $userModel->findByEmail($this->email);

        if ($user === null || !password_verify($this->password, $user['senha_hash'])) {
            http_response_code(401);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['erro' => 'Email ou senha inválidos.']);
            return;
        }

        $auth = new Auth();
        $token = $auth->processaRequisicao((int) $user['id_usuario']);

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['token' => $token]);
    }
}
