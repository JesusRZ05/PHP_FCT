<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

include_once "../../config/database.php";

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->title) || !isset($data->author) || !isset($data->year)) {
    echo json_encode(["message" => "Faltan campos requeridos"]);
    exit;
}

$query = "INSERT INTO books (title, author, year, available) VALUES (:title, :author, :year, :available)";
$stmt = $db->prepare($query);

$available = isset($data->available) ? $data->available : "yes";

$stmt->bindParam(":title", $data->title);
$stmt->bindParam(":author", $data->author);
$stmt->bindParam(":year", $data->year);
$stmt->bindParam(":available", $available);

if ($stmt->execute()) {
    echo json_encode([
        "message" => "Libro añadido correctamente",
        "id" => $db->lastInsertId()
    ]);
} else {
    echo json_encode(["message" => "Error al añadir el libro"]);
}
?>