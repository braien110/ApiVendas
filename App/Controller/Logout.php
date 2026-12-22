<?php

namespace Vendas\Api\Controller;

use PDO;

class Logout implements Controller
{
    public function __construct(
        private PDO $pdo,
        private string $token,
        private int $expiraEm
    ) {}

    public function processaRequisicao(): void
    {
        $stmt = $this->pdo->prepare('INSERT OR IGNORE INTO tokens_revogados (token_hash, expira_em) VALUES (?, ?)');
        $stmt->execute([hash('sha256', $this->token), $this->expiraEm]);

        echo json_encode(['mensagem' => 'Logout realizado.']);
    }
}
