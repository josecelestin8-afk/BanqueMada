
<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(204);
    exit;
}

$host = getenv("DB_HOST") ?: "db";
$user = getenv("DB_USER") ?: "banquemada";
$password = getenv("DB_PASSWORD") ?: "banquemada_demo";
$database = getenv("DB_NAME") ?: "banque_db";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Erreur de connexion à la base de données"
    ]);
    exit;
}

$conn->set_charset("utf8mb4");
