<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

include_once "../../config/database.php";

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->username) || !isset($data->password)) {
    echo json_encode(["message" => "Falta el usuario o la contraseña"]);
    exit;
}

$query = "SELECT id, username, password, full_name, role FROM users WHERE username = :username";
$stmt = $db->prepare($query);
$stmt->bindParam(":username", $data->username);
$stmt->execute();

if ($stmt->rowCount() > 0) {
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if (password_verify($data->password, $row["password"])) {
        echo json_encode([
            "message" => "Sesión iniciada correctamente",
            "user" => [
                "id" => $row["id"],
                "username" => $row["username"],
                "full_name" => $row["full_name"],
                "role" => $row["role"]
            ]
        ]);
    } else {
        echo json_encode(["message" => "Contraseña inválida"]);
    }
} else {
    echo json_encode(["message" => "Usuario no encontrado"]);
}
?>