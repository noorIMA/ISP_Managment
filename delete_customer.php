<?php
include 'config.php';

$id = $_GET['id'] ?? 0;

if ($id) {
    $conn->query("UPDATE customers SET is_deleted = 1 WHERE id = $id");
}

header("Location: customers.php");
exit;
