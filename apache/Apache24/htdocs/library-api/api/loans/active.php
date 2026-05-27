<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type");

include_once "../../config/database.php";

$database = new Database();
$db = $database->getConnection();

$query = "SELECT 
            loans.id AS loan_id,
            loans.loan_date,
            loans.status,
            users.id AS user_id,
            users.username,
            users.full_name,
            books.id AS book_id,
            books.title,
            books.author
          FROM loans 
          JOIN users ON loans.user_id = users.id 
          JOIN books ON loans.book_id = books.id 
          WHERE loans.status = 'active' 
          ORDER BY loans.loan_date ASC";

$stmt = $db->prepare($query);
$stmt->execute();
$loans = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($loans);
?>