<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

require_once "config/connexion.php";

$sql = "
SELECT
    SUM(solde) AS total,
    MIN(solde) AS minimum,
    MAX(solde) AS maximum
FROM client_bancaire
";

$result = $conn->query($sql);

if ($result) {
    echo json_encode($result->fetch_assoc());
} else {
    echo json_encode([
        "total" => 0,
        "minimum" => 0,
        "maximum" => 0
    ]);
}