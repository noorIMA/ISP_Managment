<?php
include 'config.php';

$id = $_GET['id'] ?? 0;
if ($id) {
    $invoice = $conn->query("SELECT status FROM invoices WHERE id=$id")->fetch_assoc();
    $new_status = $invoice['status'] === 'Paid' ? 'Unpaid' : 'Paid';
    $conn->query("UPDATE invoices SET status='$new_status' WHERE id=$id");
}

header("Location: invoices.php");
