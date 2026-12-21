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

$corpo = file_get_contents('php://input');
$dados = json_decode($corpo);

if (
    !is_object($dados) ||
    !isset($dados->email, $dados->password) ||
    !is_string($dados->email) ||
    !is_string($dados->password) ||
    trim($dados->email) === '' ||
    $dados->password === ''
) {
    http_response_code(400);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['erro' => 'Informe email e senha como textos não vazios.']);
    return;
}

$classeController = $routes[$key];
$controller = new $classeController($dados->email, $dados->password, $pdo);
$controller->processaRequisicao();
