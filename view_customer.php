<?php
include 'auth_check.php'; 
include 'includes/header.php';
include 'includes/navbar.php';
include 'includes/sidebar.php';
include 'config.php';

$id = $_GET['id'] ?? 0;

$customer = $conn->query("SELECT * FROM customers WHERE id = $id AND is_deleted = 0")->fetch_assoc();

$services_list = [];
if ($customer) {
    $srv_result = $conn->query("
        SELECT s.name, s.speed 
        FROM customer_services cs
        JOIN services s ON cs.service_id = s.id
        WHERE cs.customer_id = $id
    ");
    while ($srv = $srv_result->fetch_assoc()) {
        $services_list[] = $srv['name'] . " (" . $srv['speed'] . ")";
    }
}
?>

<link rel="stylesheet" href="assets/css/viewCustomer.css">

<div class="main-content">
    <div class="container">
        <?php if ($customer): ?>
            <div class="customer-card">
                <h3><i class="fa fa-user"></i> <?= htmlspecialchars($customer['name']) ?></h3>

                <div class="row">
                    <div class="col-md-6">
                        <p><i class="fa fa-phone"></i> <strong>Phone:</strong> <?= htmlspecialchars($customer['phone']) ?></p>
                        <p><i class="fa fa-envelope"></i> <strong>Email:</strong> <?= htmlspecialchars($customer['email']) ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><i class="fa fa-map-marker-alt"></i> <strong>Address:</strong> <?= htmlspecialchars($customer['address']) ?></p>
                    </div>
                </div>

                <p><i class="fa fa-signal"></i> <strong>Status:</strong>
                    <?php if ($customer['status'] === 'Online'): ?>
                        <span class="status-online">Online</span>
                    <?php else: ?>
                        <span class="status-offline">Offline</span>
                    <?php endif; ?>
                </p>

                <div class="section-title">Active Services</div>
                <div class="section-content">
                    <?php if (!empty($services_list)): ?>
                        <ul>
                            <?php foreach ($services_list as $srv): ?>
                                <li><i class="fa fa-check-circle"></i> <?= htmlspecialchars($srv) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else: ?>
                        <p>No active services</p>
                    <?php endif; ?>
                </div>

                <div class="section-title">Invoices</div>
<div class="section-content">
    <?php
    // استعلام يجلب كل فواتير العميل
    $invoices = $conn->query("
        SELECT * FROM invoices 
        WHERE customer_id = $id 
        ORDER BY created_at DESC
    ");

    if ($invoices->num_rows > 0): ?>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Invoice #</th>
                    <th>Total</th>
                    <th>Due Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($inv = $invoices->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($inv['invoice_number']) ?></td>
                        <td>₪<?= number_format($inv['total_amount'], 2) ?></td>
                        <td><?= htmlspecialchars($inv['due_date']) ?></td>
                        <td>
                            <?php if ($inv['status'] === 'Paid'): ?>
                                <span class="badge bg-success">Paid</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Unpaid</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No invoices found for this customer.</p>
    <?php endif; ?>
</div>


                <div class="mt-4 text-end">
                    <a href="edit_customer.php?id=<?= $customer['id'] ?>" class="btn btn-gold me-2">
                        <i class="fa fa-edit" style="color: #fff;"></i> Edit
                    </a>
                    <a href="customers.php" class="btn btn-dark-custom">
                        <i class="fa fa-arrow-left"></i> Back to Customers
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-danger">Customer not found.</div>
            <div class="mt-2 text-end">
                <a href="customers.php" class="btn btn-dark-custom">
                    <i class="fa fa-arrow-left"></i> Back to Customers
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
