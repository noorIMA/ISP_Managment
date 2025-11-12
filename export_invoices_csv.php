<?php
include 'config.php';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=invoices.csv');

$output = fopen('php://output', 'w');
fwrite($output, "\xEF\xBB\xBF"); 


fputcsv($output, ['Invoice Number', 'Customer', 'Service', 'Amount', 'Due Date', 'Status']);

$query = "
    SELECT 
        i.invoice_number,
        c.name AS customer_name,
        ii.service_name,
        ii.service_price AS amount,
        i.due_date,
        i.status
    FROM invoices i
    JOIN customers c ON i.customer_id = c.id
    JOIN invoice_items ii ON ii.invoice_id = i.id
";

$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, [
            $row['invoice_number'],
            $row['customer_name'],
            $row['service_name'],
            $row['amount'],
            $row['due_date'],
            $row['status']
        ]);
    }
} else {
    fputcsv($output, ['No data found']);
}

fclose($output);
exit;
?>
