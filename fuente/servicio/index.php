<?php
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($uri === '/salud') {
    header('Content-Type: application/json');
    try {
        $host = getenv('DB_HOST') ?: 'boveda';
        $db   = getenv('DB_NAME') ?: 'reclamos';
        $user = getenv('DB_USER') ?: 'root';
        $pass = getenv('DB_PASSWORD') ?: 'root2026';
        new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
        http_response_code(200);
        echo json_encode(['ok' => true, 'servicio' => 'nucleo']);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
    }
    exit;
}

echo "Servicio nucleo activo";
