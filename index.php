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

$controller = new $routes[$key]();
$controller->processaRequisicao();
