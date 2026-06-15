<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

require_once "config/connexion.php";

$data = json_decode(file_get_contents("php://input"), true);

$login = $data["login"] ?? "";
$password = $data["password"] ?? "";

// Échapper les caractères spéciaux pour éviter les injections SQL
$login = $conn->real_escape_string($login);

// Modifier la requête pour accepter soit le login soit l'email
$sql = "SELECT * FROM utilisateur 
        WHERE (login = '$login' OR email = '$login')
        AND password = '$password'";

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    
    $user = $result->fetch_assoc();
    
    echo json_encode([
        "success" => true,
        "message" => "Connexion réussie",
        "user" => [
            "id" => $user["id"],
            "login" => $user["login"],
            "nom" => $user["nom"] ?? $user["login"],
            "email" => $user["email"] ?? "",
            "role" => $user["role"] ?? "utilisateur"
        ]
    ]);

} else {

    echo json_encode([
        "success" => false,
        "message" => "Email/Login ou mot de passe incorrect"
    ]);

}

$conn->close();
?>