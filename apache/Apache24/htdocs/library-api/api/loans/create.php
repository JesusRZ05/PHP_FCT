<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

include_once "../../config/database.php";

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->user_id) || !isset($data->book_id)) {
    echo json_encode(["message" => "Faltan campos requeridos"]);
    exit;
}

// Comprueba si el libro existe y si está disponible
$book_query = "SELECT id, available FROM books WHERE id = :book_id";
$book_stmt = $db->prepare($book_query);
$book_stmt->bindParam(":book_id", $data->book_id);
$book_stmt->execute();

if ($book_stmt->rowCount() == 0) {
    echo json_encode(["message" => "Libro no encontrado"]);
    exit;
}

$book = $book_stmt->fetch(PDO::FETCH_ASSOC);
if ($book["available"] == "no") {
    echo json_encode(["message" => "El libro no está disponible para préstamos"]);
    exit;
}

// Comprueba si el usuario existe
$user_query = "SELECT id FROM users WHERE id = :user_id";
$user_stmt = $db->prepare($user_query);
$user_stmt->bindParam(":user_id", $data->user_id);
$user_stmt->execute();

if ($user_stmt->rowCount() == 0) {
    echo json_encode(["message" => "Usuario no encontrado"]);
    exit;
}

// Comprueba si el usuario ya tiene prestado el libro
$loan_check = "SELECT id FROM loans WHERE user_id = :user_id AND book_id = :book_id AND status = 'active'";
$loan_check_stmt = $db->prepare($loan_check);
$loan_check_stmt->bindParam(":user_id", $data->user_id);
$loan_check_stmt->bindParam(":book_id", $data->book_id);
$loan_check_stmt->execute();

if ($loan_check_stmt->rowCount() > 0) {
    echo json_encode(["message" => "El usuario ya tiene prestado el libro"]);
    exit;
}

// Comenzar transacción
$db->beginTransaction();

try {
    // Crear pedido
    $loan_query = "INSERT INTO loans (user_id, book_id, loan_date, status) VALUES (:user_id, :book_id, CURDATE(), 'active')";
    $loan_stmt = $db->prepare($loan_query);
    $loan_stmt->bindParam(":user_id", $data->user_id);
    $loan_stmt->bindParam(":book_id", $data->book_id);
    $loan_stmt->execute();

    // Marcar libro como no disponible
    $update_book = "UPDATE books SET available = 'no' WHERE id = :book_id";
    $update_stmt = $db->prepare($update_book);
    $update_stmt->bindParam(":book_id", $data->book_id);
    $update_stmt->execute();

    $db->commit();

    echo json_encode([
        "message" => "Préstamo registrado correctamente",
        "loan_id" => $db->lastInsertId()
    ]);
} catch (Exception $e) {
    $db->rollBack();
    echo json_encode(["message" => "Error al registrar el préstamo: " . $e->getMessage()]);
}
?>