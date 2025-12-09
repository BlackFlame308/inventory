<?php
require "db.php";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM items WHERE product_id = ?");
$stmt->execute([$id]);

header("Location: index.php");
exit;
?>
