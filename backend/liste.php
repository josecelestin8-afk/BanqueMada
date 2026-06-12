<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

require_once "config/connexion.php";

$sql = "SELECT * FROM client_bancaire ORDER BY numCompte";

$result = $conn->query($sql);

$clients = [];

while($row = $result->fetch_assoc()){
    $clients[] = $row;
}

echo json_encode($clients);