<?php 
include 'auth_check.php'; 
include 'includes/header.php';
include 'includes/navbar.php';
include 'includes/sidebar.php';
include 'config.php'; 

$search = $_GET['search_customer'] ?? '';
$filter_status = $_GET['filter_status'] ?? '';
$filter_month = $_GET['filter_month'] ?? '';
?>

<link rel="stylesheet" href="assets/css/invoices.css">

<div class="main-content">
    <div class="container-fluid">
        <h2 class="mb-4 fw-bold text-dark">Invoices</h2>

        <form method="GET" class="row mb-4">
            <div class="col-md-3">
                <input type="text" name="search_customer" class="form-control" placeholder="Search by customer" value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-md-3">
                <select name="filter_status" class="form-select">
                    <option value="">All Status</option>
                    <option value="Paid" <?= $filter_status == 'Paid' ? 'selected' : '' ?>>Paid</option>
                    <option value="Unpaid" <?= $filter_status == 'Unpaid' ? 'selected' : '' ?>>Unpaid</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="month" name="filter_month" class="form-control" value="<?= htmlspecialchars($filter_month) ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-search-gold w-100"><i class="fa fa-search"></i> Search</button>
            </div>
            <div class="col-md-2 text-end">
                <a href="generate_invoices.php" class="btn btn-gold w-100"><i class="fa fa-plus"></i> Generate Invoices</a>
            </div>
        </form>

        <div class="mb-3 text-end">
            <a href="export_invoices_csv.php?search_customer=<?= urlencode($search) ?>&filter_status=<?= urlencode($filter_status) ?>&filter_month=<?= urlencode($filter_month) ?>" 
               class="btn btn-success me-2">
               <i class="fa fa-file-excel"></i> Download All (Excel)
            </a>

            <a href="export_invoices_pdf.php?search_customer=<?= urlencode($search) ?>&filter_status=<?= urlencode($filter_status) ?>&filter_month=<?= urlencode($filter_month) ?>" 
               class="btn btn-danger">
               <i class="fa fa-file-pdf"></i> Download All (PDF)
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Invoice #</th>
                        <th>Customer</th>
                        <th>Total Amount</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $query = "SELECT i.*, c.name AS customer_name 
                          FROM invoices i
                          JOIN customers c ON i.customer_id = c.id
                          WHERE 1";

                if ($search) {
                    $search_safe = $conn->real_escape_string($search);
                    $query .= " AND c.name LIKE '%$search_safe%'";
                }
                if ($filter_status) {
                    $status_safe = $conn->real_escape_string($filter_status);
                    $query .= " AND i.status = '$status_safe'";
                }
                if ($filter_month) {
                    $month_safe = $conn->real_escape_string($filter_month);
                    $query .= " AND DATE_FORMAT(i.created_at, '%Y-%m') = '$month_safe'";
                }

                $query .= " ORDER BY i.created_at DESC";

                $result = $conn->query($query);

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td>{$row['invoice_number']}</td>
                                <td>{$row['customer_name']}</td>
                                <td>₪".number_format($row['total_amount'],2)."</td>
                                <td>".date('Y-m-d', strtotime($row['due_date']))."</td>
                                <td>{$row['status']}</td>
                                <td>
                                    <a href='view_invoice.php?id={$row['id']}' class='btn btn-sm btn-view-gold'><i class='fa fa-eye'></i></a>
                                    <a href='toggle_invoice_status.php?id={$row['id']}' class='btn btn-sm btn-warning'><i class='fa fa-exchange-alt'></i></a>
                                </td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' class='text-center text-muted'>No invoices found</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
