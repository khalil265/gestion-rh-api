<?php

header("Content-Type: application/json");

$host = "localhost";
$port = "3306";
$dbname = "gestion_agent";
$user = "root";
$password = "Kh@lil01";

try {

    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $user,
        $password
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        "message" => "Erreur connexion MySQL",
        "error" => $e->getMessage()
    ]);

    exit;
}