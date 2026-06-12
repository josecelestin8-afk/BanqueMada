<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

require_once "config/connexion.php";

$data = json_decode(file_get_contents("php://input"), true);

$numCompte = $data["numCompte"] ?? "";
$nom = trim($data["nom"] ?? "");
$solde = floatval($data["solde"] ?? 0);

if ($numCompte === "" || $nom === "") {
    echo json_encode([
        "success" => false,
        "message" => "Données invalides"
    ]);
    exit;
}

$stmt = $conn->prepare("
    UPDATE client_bancaire
    SET nom = ?, solde = ?
    WHERE numCompte = ?
");

$stmt->bind_param("sds", $nom, $solde, $numCompte);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Modification réussie"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Erreur modification"
    ]);
}

$stmt->close();
$conn->close();