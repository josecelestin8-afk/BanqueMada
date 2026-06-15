<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

require_once "config/connexion.php";

$data = json_decode(file_get_contents("php://input"), true);

$nom = trim($data["nom"] ?? "");
$solde = floatval($data["solde"] ?? 0);

/* ✔ VALIDATION */
if ($nom === "") {
    echo json_encode([
        "success" => false,
        "message" => "Nom invalide"
    ]);
    exit;
}

$numCompte = sprintf(
    "%03d-%03d-%03d-%03d",
    rand(0, 999),
    rand(0, 999),
    rand(0, 999),
    rand(0, 999)
);

/* ✔ PREPARED STATEMENT (SECURISÉ) */
$stmt = $conn->prepare("
    INSERT INTO client_bancaire (numCompte, nom, solde)
    VALUES (?, ?, ?)
");

$stmt->bind_param("ssd", $numCompte, $nom, $solde);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Insertion réussie",
        "numCompte" => $numCompte
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Insertion échouée"
    ]);
}

$stmt->close();
$conn->close();