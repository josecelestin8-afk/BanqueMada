<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

require_once "config/connexion.php";

$data = json_decode(file_get_contents("php://input"), true);

$nom = trim($data["nom"] ?? "");
$email = trim($data["email"] ?? "");
$login = trim($data["login"] ?? "");
$password = $data["password"] ?? "";
$role = $data["role"] ?? "utilisateur";

// Validation
if ($nom === "" || $email === "" || $login === "" || $password === "") {
    echo json_encode([
        "success" => false,
        "message" => "Tous les champs sont requis"
    ]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode([
        "success" => false,
        "message" => "Email invalide"
    ]);
    exit;
}

if (strlen($password) < 4) {
    echo json_encode([
        "success" => false,
        "message" => "Le mot de passe doit contenir au moins 4 caractères"
    ]);
    exit;
}

// Vérifier si le login existe déjà
$check_sql = "SELECT id FROM utilisateur WHERE login = ? OR email = ?";
$check_stmt = $conn->prepare($check_sql);
$check_stmt->bind_param("ss", $login, $email);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows > 0) {
    echo json_encode([
        "success" => false,
        "message" => "Ce nom d'utilisateur ou email existe déjà"
    ]);
    $check_stmt->close();
    $conn->close();
    exit;
}
$check_stmt->close();

// Insérer le nouvel utilisateur
$sql = "INSERT INTO utilisateur (nom, email, login, password, role) VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssss", $nom, $email, $login, $password, $role);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "✅ Inscription réussie ! Vous pouvez maintenant vous connecter."
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "❌ Erreur lors de l'inscription"
    ]);
}

$stmt->close();
$conn->close();
?>