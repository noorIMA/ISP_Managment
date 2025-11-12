<?php
include 'config.php';

$id = intval($_GET['id'] ?? 0); 

if ($id > 0) {
    $stmt = $conn->prepare("UPDATE customers SET is_deleted = 0 WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: recycle_customers.php");
exit;
?>
