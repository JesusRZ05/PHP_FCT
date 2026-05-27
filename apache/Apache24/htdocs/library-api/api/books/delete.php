<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: DELETE, POST");
header("Access-Control-Allow-Headers: Content-Type");

include_once "../../config/database.php";

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->id)) {
    echo json_encode(["message" => "Se requiere un ID"]);
    exit;
}

$query = "DELETE FROM books WHERE id = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(":id", $data->id);

if ($stmt->execute()) {
    if ($stmt->rowCount() > 0) {
        echo json_encode(["message" => "Libro eliminado correctamente"]);
    } else {
        echo json_encode(["message" => "Libro no encontrado"]);
    }
} else {
    echo json_encode(["message" => "Error al eliminar el libro"]);
}
?>