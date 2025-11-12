<?php
include 'auth_check.php'; 
include 'includes/header.php';
include 'includes/navbar.php';
include 'includes/sidebar.php';
include 'config.php';

$customers = $conn->query("SELECT * FROM customers WHERE is_deleted = 0");

if ($customers->num_rows > 0) {
    while ($customer = $customers->fetch_assoc()) {
        $customer_id = $customer['id'];

        $services_result = $conn->query("
            SELECT s.id AS service_id, s.name, s.monthly_price
            FROM customer_services cs
            JOIN services s ON cs.service_id = s.id
            WHERE cs.customer_id = $customer_id
        ");

        if ($services_result->num_rows == 0) continue;

        $total_amount = 0;
        $services = [];
        while ($srv = $services_result->fetch_assoc()) {
            $total_amount += $srv['monthly_price'];
            $services[] = $srv;
        }

        $invoice_number = "INV" . date('YmdHis') . rand(100, 999);

        $due_date = date('Y-m-d');
        $stmt = $conn->prepare("INSERT INTO invoices (invoice_number, customer_id, total_amount, due_date, status, created_at) VALUES (?, ?, ?, ?, 'Unpaid', NOW())");
        $stmt->bind_param("sids", $invoice_number, $customer_id, $total_amount, $due_date);
        $stmt->execute();
        $invoice_id = $stmt->insert_id;

        $stmt_item = $conn->prepare("INSERT INTO invoice_items (invoice_id, service_id, service_name, service_price) VALUES (?, ?, ?, ?)");
        foreach ($services as $srv) {
            $stmt_item->bind_param("iisd", $invoice_id, $srv['service_id'], $srv['name'], $srv['monthly_price']);
            $stmt_item->execute();
        }
    }

    echo "<script>
            alert('Invoices generated successfully!');
            window.location.href = 'invoices.php';
          </script>";
} else {
    echo "<script>
            alert('No customers found.');
            window.location.href = 'invoices.php';
          </script>";
}
?>
