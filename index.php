<?php

require_once __DIR__ . '/bootstrap.php';
$routes = require __DIR__ . '/Routes/api.php';


$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$key = "$method|$path";

if (!isset($routes[$key])) {
    http_response_code(404);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['erro' => 'Rota não encontrada.']);
    return;
}

header('Content-Type: application/json; charset=utf-8');

if ($key === 'POST|/login') {
    $dados = json_decode(file_get_contents('php://input'));

    if (
        !is_object($dados) ||
        !isset($dados->email, $dados->password) ||
        !is_string($dados->email) ||
        !is_string($dados->password) ||
        trim($dados->email) === '' ||
        $dados->password === ''
    ) {
        http_response_code(400);
        echo json_encode(['erro' => 'Informe email e senha como textos não vazios.']);
        return;
    }

    (new \Vendas\Api\Controller\Login($dados->email, $dados->password, $pdo))->processaRequisicao();
    return;
}

$authorization = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
if (!preg_match('/^Bearer ([^\s]+)$/i', $authorization, $matches)) {
    http_response_code(401);
    echo json_encode(['erro' => 'Informe um token Bearer válido.']);
    return;
}

$token = $matches[1];
try {
    $claims = (new \Vendas\Api\Middleware\VerifyAuth($pdo))->processaRequisicao($token);
} catch (\UnexpectedValueException | \DomainException | \InvalidArgumentException $e) {
    http_response_code(401);
    echo json_encode(['erro' => 'Token inválido ou expirado.']);
    return;
}

if ($key === 'POST|/logout') {
    (new \Vendas\Api\Controller\Logout($pdo, $token, (int) $claims->exp))->processaRequisicao();
    return;
}

echo json_encode(['autenticado' => true, 'id_usuario' => (int) $claims->sub]);
