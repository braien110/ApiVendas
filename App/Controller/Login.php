<?php

namespace Vendas\Api\Controller;

class Login implements Controller
{
    public function processaRequisicao(): void
    {
        http_response_code(501);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['erro' => 'Login ainda não implementado.']);
    }
}
