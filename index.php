<?php

require_once 'db.php';
require_once 'TaskController.php';

header("Content-Type: application/json");

$controller = new TaskController($pdo);

$method = $_SERVER['REQUEST_METHOD'];

$uri = $_SERVER['REQUEST_URI'];
$uri = str_replace('/todo-api/', '', $uri);

$parts = explode('/', trim($uri, '/'));

$resource = $parts[0] ?? null;
$id = $parts[1] ?? null;

if ($method === 'GET' && $resource === 'tasks' && !$id) {
    $controller->getAll();
}

if ($method === 'GET' && $resource === 'tasks' && $id) {
    $controller->getOne($id);
}

if ($method === 'POST' && $resource === 'tasks') {
    $controller->create();
}

if ($method === 'PUT' && $resource === 'tasks' && $id) {
    $controller->update($id);
}

if ($method === 'DELETE' && $resource === 'tasks' && $id) {
    $controller->delete($id);
}

http_response_code(405);
echo json_encode(["error" => "Method not allowed"]);