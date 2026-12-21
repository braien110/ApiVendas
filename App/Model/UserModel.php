<?php

namespace Vendas\Api\Model;

use PDO;

class UserModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function emailVerify(string $email)
    {
        $sql = "SELECT * FROM usuarios WHERE email = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(1, $email);
        $stmt->execute();

        $date = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return json_encode($date);
    }
}
