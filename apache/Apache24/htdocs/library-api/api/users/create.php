<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

include_once "../../config/database.php";

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->username) || !isset($data->password) || !isset($data->full_name)) {
    echo json_encode(["message" => "Faltan campos requeridos"]);
    exit;
}

// Comprueba si el nombre de usuario ya existe
$check_query = "SELECT id FROM users WHERE username = :username";
$check_stmt = $db->prepare($check_query);
$check_stmt->bindParam(":username", $data->username);
$check_stmt->execute();

if ($check_stmt->rowCount() > 0) {
    echo json_encode(["message" => "El nombre de usuario ya existe"]);
    exit;
}

$query = "INSERT INTO users (username, password, full_name, role) VALUES (:username, :password, :full_name, :role)";
$stmt = $db->prepare($query);

$hashed_password = password_hash($data->password, PASSWORD_BCRYPT);
$role = isset($data->role) ? $data->role : "reader";

$stmt->bindParam(":username", $data->username);
$stmt->bindParam(":password", $hashed_password);
$stmt->bindParam(":full_name", $data->full_name);
$stmt->bindParam(":role", $role);

if ($stmt->execute()) {
    echo json_encode([
        "message" => "Usuario creado correctamente",
        "id" => $db->lastInsertId()
    ]);
} else {
    echo json_encode(["message" => "Error al crear el usuario"]);
}
?>