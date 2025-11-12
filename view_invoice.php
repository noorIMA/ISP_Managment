<?php
include 'auth_check.php'; 
include 'includes/header.php';
include 'includes/navbar.php';
include 'includes/sidebar.php';
include 'config.php';

$invoice_id = $_GET['id'] ?? 0;

$stmt = $conn->prepare("
    SELECT i.*, c.name AS customer_name, c.phone, c.email, c.address
    FROM invoices i
    JOIN customers c ON i.customer_id = c.id
    WHERE i.id = ? 
");
$stmt->bind_param("i", $invoice_id);
$stmt->execute();
$result = $stmt->get_result();
$invoice = $result->fetch_assoc();

$items = [];
if ($invoice) {
    $items_result = $conn->query("SELECT * FROM invoice_items WHERE invoice_id = $invoice_id");
    while ($row = $items_result->fetch_assoc()) {
        $items[] = $row;
    }
}
?>

<link rel="stylesheet" href="assets/css/viewInvoice.css">

<div class="main-content">
    <div class="container">
        <?php if ($invoice): ?>
            <div class="invoice-card">
                <h3><i class="fa fa-file-invoice"></i> Invoice <?= htmlspecialchars($invoice['invoice_number']) ?></h3>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong>Customer:</strong> <?= htmlspecialchars($invoice['customer_name']) ?></p>
                        <p><strong>Phone:</strong> <?= htmlspecialchars($invoice['phone']) ?></p>
                        <p><strong>Email:</strong> <?= htmlspecialchars($invoice['email']) ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Address:</strong> <?= htmlspecialchars($invoice['address']) ?></p>
                        <p><strong>Due Date:</strong> <?= $invoice['due_date'] ?></p>
                        <p><strong>Status:</strong> <?= $invoice['status'] ?></p>
                    </div>
                </div>

                <h5>Services</h5>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Service Name</th>
                            <th>Price (₪)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $total = 0;
                        foreach ($items as $index => $item): 
                            $total += $item['service_price'];
                        ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($item['service_name']) ?></td>
                                <td><?= number_format($item['service_price'], 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <tr>
                            <td colspan="2" class="text-end"><strong>Total</strong></td>
                            <td><strong>₪<?= number_format($total, 2) ?></strong></td>
                        </tr>
                    </tbody>
                </table>

                <div class="mt-3 text-end">
                    <a href="invoices.php" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Back to Invoices</a>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-danger">Invoice not found.</div>
            <a href="invoices.php" class="btn btn-secondary mt-2"><i class="fa fa-arrow-left"></i> Back to Invoices</a>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
