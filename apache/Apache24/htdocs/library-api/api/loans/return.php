<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: PUT, POST");
header("Access-Control-Allow-Headers: Content-Type");

include_once "../../config/database.php";

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->loan_id)) {
    echo json_encode(["message" => "Se requiere un ID"]);
    exit;
}

// Comprueba si el préstamo existe y si está activo
$check_query = "SELECT id, book_id, status FROM loans WHERE id = :loan_id";
$check_stmt = $db->prepare($check_query);
$check_stmt->bindParam(":loan_id", $data->loan_id);
$check_stmt->execute();

if ($check_stmt->rowCount() == 0) {
    echo json_encode(["message" => "Préstamo no encontrado"]);
    exit;
}

$loan = $check_stmt->fetch(PDO::FETCH_ASSOC);
if ($loan["status"] == "returned") {
    echo json_encode(["message" => "El libro ya ha sido devuelto"]);
    exit;
}

// Comenzar transacción
$db->beginTransaction();

try {
    // Actualizar el préstamo
    $loan_query = "UPDATE loans SET status = 'returned', return_date = CURDATE() WHERE id = :loan_id";
    $loan_stmt = $db->prepare($loan_query);
    $loan_stmt->bindParam(":loan_id", $data->loan_id);
    $loan_stmt->execute();

    // Marcar libro como disponible
    $book_query = "UPDATE books SET available = 'yes' WHERE id = :book_id";
    $book_stmt = $db->prepare($book_query);
    $book_stmt->bindParam(":book_id", $loan["book_id"]);
    $book_stmt->execute();

    $db->commit();

    echo json_encode(["message" => "Libro devuelto correctamente"]);
} catch (Exception $e) {
    $db->rollBack();
    echo json_encode(["message" => "Error al devolver el libro: " . $e->getMessage()]);
}
?>