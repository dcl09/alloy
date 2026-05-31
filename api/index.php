<?php

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Method Not Allowed']);
    exit();
}

 $path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
 $segments = explode('/', $path);

 $api_index = array_search('api', $segments);

if ($api_index === false) {
    http_response_code(404);
    echo json_encode(['error' => 'API endpoint not found']);
    exit();
}

 $resource = $segments[$api_index + 1] ?? null;
 $id = isset($segments[$api_index + 2]) && is_numeric($segments[$api_index + 2])
    ? (int)$segments[$api_index + 2]
    : null;

match ($resource) {
    'classes'   => require __DIR__ . '/v1/classes.php',
    'trainers'  => require __DIR__ . '/v1/trainers.php',
    'equipment' => require __DIR__ . '/v1/equipment.php',
    'reviews'   => require __DIR__ . '/v1/reviews.php',
    default     => (function () {
        http_response_code(404);
        echo json_encode([
            'error'     => 'Resource not found',
            'available' => ['classes', 'trainers', 'equipment', 'reviews'],
        ]);
    })()
};