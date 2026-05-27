<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: PUT, POST");
header("Access-Control-Allow-Headers: Content-Type");

include_once "../../config/database.php";

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->id)) {
    echo json_encode(["message" => "Se requiere un ID"]);
    exit;
}

$fields = [];
$params = [":id" => $data->id];

if (isset($data->title)) {
    $fields[] = "title = :title";
    $params[":title"] = $data->title;
}
if (isset($data->author)) {
    $fields[] = "author = :author";
    $params[":author"] = $data->author;
}
if (isset($data->year)) {
    $fields[] = "year = :year";
    $params[":year"] = $data->year;
}
if (isset($data->available)) {
    $fields[] = "available = :available";
    $params[":available"] = $data->available;
}

if (empty($fields)) {
    echo json_encode(["message" => "No hay ningún campo que cambiar"]);
    exit;
}

$query = "UPDATE books SET " . implode(", ", $fields) . " WHERE id = :id";
$stmt = $db->prepare($query);

if ($stmt->execute($params)) {
    if ($stmt->rowCount() > 0) {
        echo json_encode(["message" => "Libro editado correctamente"]);
    } else {
        echo json_encode(["message" => "No se hicieron cambios o no se econtró el libro"]);
    }
} else {
    echo json_encode(["message" => "Error al editar el libro"]);
}
?>