<?php

use App\Controllers\MainController;

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($uri === '/' || $uri === '/home') {
    $controller = new MainController();
    $controller->index();
} elseif ($uri === '/form/submit' && $_SERVER['REQUEST_METHOD'] === 'POST') {

} else {
    http_response_code(404);
    echo "404 Not Found";
}