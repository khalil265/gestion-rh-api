<?php

header("Access-Control-Allow-Origin: *");

header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");

header("Access-Control-Allow-Headers: Content-Type, Authorization");

header("Content-Type: application/json; charset=utf-8");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {

    http_response_code(200);

    exit();
}

$type = $_GET["type"] ?? "";

$references = [

    "services" => [
        "Ressources humaines",
        "Comptabilité",
        "Informatique",
        "Logistique",
        "Administration",
        "Commercial"
    ],

    "directions" => [
        "Direction générale",
        "Direction financière",
        "Direction technique",
        "Direction administrative et Financière",
        "Direction Commerciale"
    ],

    "statuts-agent" => [
        "Permanent",
        "Contractuel",
        "Stagiaire",
        "Consultant"
    ],

    "niveaux-etude" => [
        "BFEM",
        "Baccalauréat",
        "BTS",
        "Licence",
        "Master",
        "Doctorat",
        "Autre"
    ],

    "diplomes" => [
        "Baccalauréat",
        "BTS",
        "Licence",
        "Master",
        "Doctorat"
    ],

    "specialites" => [
        "Finance",
        "Informatique",
        "Gestion",
        "Administration",
        "Droit"
    ],

    "banques" => [
        "CBAO",
        "SGBS",
        "BOA",
        "Ecobank"
    ]
];

echo json_encode(
    $references[$type] ?? [],
    JSON_UNESCAPED_UNICODE
);