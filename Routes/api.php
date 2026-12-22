<?php

return [
    'POST|/login' => \Vendas\Api\Controller\Login::class,
    'POST|/verifyAuth' => \Vendas\Api\Middleware\VerifyAuth::class,
    'POST|/verifyLogin' => \Vendas\Api\Middleware\VerifyAuth::class,
    'POST|/logout' => \Vendas\Api\Controller\Logout::class,
];
