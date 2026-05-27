<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type");

include_once "../../config/database.php";

$database = new Database();
$db = $database->getConnection();

$search = isset($_GET['search']) ? $_GET['search'] : '';

if (!empty($search)) {
    $query = "SELECT id, title, author, year, available FROM books 
              WHERE title LIKE :search OR author LIKE :search 
              ORDER BY title ASC";
    $stmt = $db->prepare($query);
    $searchTerm = "%{$search}%";
    $stmt->bindParam(":search", $searchTerm);
} else {
    $query = "SELECT id, title, author, year, available FROM books ORDER BY title ASC";
    $stmt = $db->prepare($query);
}

$stmt->execute();
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($books);
?>