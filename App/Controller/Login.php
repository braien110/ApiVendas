<?php

namespace Vendas\Api\Controller;

use Override;
use Vendas\Api\Middleware\Auth;
use Vendas\Api\Model\UserModel;
use Vendas\Api\Entity\UserEntity;

class Login implements Controller
{
    private string $email;
    private string $password;
    private \PDO $pdo;

    public function __construct(string $email, string $password,\PDO $pdo)
    {
        $this->email = $email;
        $this->password = $password;
        $this->pdo = $pdo;
    }

    #[Override]
    public function processaRequisicao(): void
    {
        $data = new UserModel($this->pdo);
        $result = $data->emailVerify($this->email);

    }
}
