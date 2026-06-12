<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

require_once "config/connexion.php";

$data = json_decode(file_get_contents("php://input"), true);

$numCompte = $data["numCompte"] ?? "";

if ($numCompte === "") {
    echo json_encode([
        "success" => false,
        "message" => "NumCompte invalide"
    ]);
    exit;
}

$stmt = $conn->prepare("
    DELETE FROM client_bancaire
    WHERE numCompte = ?
");

$stmt->bind_param("s", $numCompte);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Suppression réussie"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Erreur suppression"
    ]);
}

$stmt->close();
$conn->close();