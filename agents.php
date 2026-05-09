<?php

header("Access-Control-Allow-Origin: *");

header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");

header("Access-Control-Allow-Headers: Content-Type, Authorization");

header("Content-Type: application/json; charset=utf-8");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {

    http_response_code(200);

    exit();
}

require_once "db.php";

$method = $_SERVER["REQUEST_METHOD"];
$id = $_GET["id"] ?? null;

/*
|--------------------------------------------------------------------------
| GET
|--------------------------------------------------------------------------
*/

if ($method === "GET") {

    $stmt = $pdo->query("
        SELECT
            id,
            matricule,
            nom,
            prenom,
            sexe,
            telephone_principal AS telephonePrincipal,
            email,
            service,
            direction,
            statut_agent AS statutAgent,
            niveau_etude AS niveauEtude,
            diplome,
            specialite,
            actif
        FROM agents
        ORDER BY id DESC
    ");

    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(
        $data,
        JSON_UNESCAPED_UNICODE |
        JSON_INVALID_UTF8_SUBSTITUTE
    );

    exit;
}

/*
|--------------------------------------------------------------------------
| POST
|--------------------------------------------------------------------------
*/

if ($method === "POST") {

    $data = json_decode(
        file_get_contents("php://input"),
        true
    );

    $stmt = $pdo->prepare("
        INSERT INTO agents (

            matricule,
            nom,
            prenom,
            sexe,
            telephone_principal,
            email,
            service,
            direction,
            statut_agent,
            niveau_etude,
            diplome,
            specialite,
            actif

        )

        VALUES (

            :matricule,
            :nom,
            :prenom,
            :sexe,
            :telephone_principal,
            :email,
            :service,
            :direction,
            :statut_agent,
            :niveau_etude,
            :diplome,
            :specialite,
            :actif

        )
    ");

    $stmt->execute([

        ":matricule" =>
            $data["matricule"] ?? "",

        ":nom" =>
            $data["nom"] ?? "",

        ":prenom" =>
            $data["prenom"] ?? "",

        ":sexe" =>
            $data["sexe"] ?? "",

        ":telephone_principal" =>
            $data["telephonePrincipal"] ?? "",

        ":email" =>
            $data["email"] ?? "",

        ":service" =>
            $data["service"] ?? "",

        ":direction" =>
            $data["direction"] ?? "",

        ":statut_agent" =>
            $data["statutAgent"] ?? "",

        ":niveau_etude" =>
            $data["niveauEtude"] ?? "",

        ":diplome" =>
            $data["diplome"] ?? "",

        ":specialite" =>
            $data["specialite"] ?? "",

        ":actif" =>
            $data["actif"] ?? "Oui"
    ]);

    $newId = $pdo->lastInsertId();

    echo json_encode([
        "id" => $newId,
        "matricule" => $data["matricule"] ?? "",
        "nom" => $data["nom"] ?? "",
        "prenom" => $data["prenom"] ?? "",
        "sexe" => $data["sexe"] ?? "",
        "telephonePrincipal" => $data["telephonePrincipal"] ?? "",
        "email" => $data["email"] ?? "",
        "service" => $data["service"] ?? "",
        "direction" => $data["direction"] ?? "",
        "statutAgent" => $data["statutAgent"] ?? "",
        "niveauEtude" => $data["niveauEtude"] ?? "",
        "diplome" => $data["diplome"] ?? "",
        "specialite" => $data["specialite"] ?? "",
        "actif" => $data["actif"] ?? "Oui"
    ]);

    exit;
}

/*
|--------------------------------------------------------------------------
| PUT
|--------------------------------------------------------------------------
*/

if ($method === "PUT") {

    if (!$id) {

        http_response_code(400);

        echo json_encode([
            "message" => "ID obligatoire"
        ]);

        exit;
    }

    $data = json_decode(
        file_get_contents("php://input"),
        true
    );

    $stmt = $pdo->prepare("
        UPDATE agents SET

            matricule = :matricule,
            nom = :nom,
            prenom = :prenom,
            sexe = :sexe,
            telephone_principal = :telephone_principal,
            email = :email,
            service = :service,
            direction = :direction,
            statut_agent = :statut_agent,
            niveau_etude = :niveau_etude,
            diplome = :diplome,
            specialite = :specialite,
            actif = :actif

        WHERE id = :id
    ");

    $stmt->execute([

        ":id" => $id,

        ":matricule" =>
            $data["matricule"] ?? "",

        ":nom" =>
            $data["nom"] ?? "",

        ":prenom" =>
            $data["prenom"] ?? "",

        ":sexe" =>
            $data["sexe"] ?? "",

        ":telephone_principal" =>
            $data["telephonePrincipal"] ?? "",

        ":email" =>
            $data["email"] ?? "",

        ":service" =>
            $data["service"] ?? "",

        ":direction" =>
            $data["direction"] ?? "",

        ":statut_agent" =>
            $data["statutAgent"] ?? "",

        ":niveau_etude" =>
            $data["niveauEtude"] ?? "",

        ":diplome" =>
            $data["diplome"] ?? "",

        ":specialite" =>
            $data["specialite"] ?? "",

        ":actif" =>
            $data["actif"] ?? "Oui"
    ]);

    echo json_encode([
        "id" => $id,
        "message" => "Agent modifié avec succès"
    ]);

    exit;
}

/*
|--------------------------------------------------------------------------
| DELETE
|--------------------------------------------------------------------------
*/

if ($method === "DELETE") {

    if (!$id) {

        http_response_code(400);

        echo json_encode([
            "message" => "ID obligatoire"
        ]);

        exit;
    }

    $stmt = $pdo->prepare("
        DELETE FROM agents
        WHERE id = :id
    ");

    $stmt->execute([
        ":id" => $id
    ]);

    echo json_encode([
        "message" => "Agent supprimé avec succès"
    ]);

    exit;
}

/*
|--------------------------------------------------------------------------
| METHOD NOT ALLOWED
|--------------------------------------------------------------------------
*/

http_response_code(405);

echo json_encode([
    "message" => "Méthode non autorisée"
]);