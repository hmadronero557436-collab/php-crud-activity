<?php
require 'database.php';

if (!isset($_GET['id'])) {
    die("Invalid ID");
}

$id = $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM transactions WHERE id = :id");
$stmt->execute([':id' => $id]);

header("Location: read.php");
exit();
?>