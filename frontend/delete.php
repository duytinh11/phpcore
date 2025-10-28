<?php
require_once '../backend/db.php';

$database = new Database();
$db = $database->connect();

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = $_GET['id'];

$query = "DELETE FROM students WHERE id = :id";
try {
    $stmt = $db->prepare($query);
    $stmt->execute([':id' => $id]);
} catch(PDOException $e) {
    // Handle error if needed
}

header('Location: index.php');
exit;
?>