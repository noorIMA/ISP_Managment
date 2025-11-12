<?php
include 'auth_check.php'; 
include 'includes/header.php';
include 'includes/navbar.php';
include 'includes/sidebar.php';
include 'config.php';

if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']); 

    if ($delete_id > 0) {
        $stmt_services = $conn->prepare("DELETE FROM customer_services WHERE customer_id = ?");
        if ($stmt_services) {
            $stmt_services->bind_param("i", $delete_id);
            $stmt_services->execute();
            $stmt_services->close();
        }

        $stmt_customer = $conn->prepare("DELETE FROM customers WHERE id = ?");
        if ($stmt_customer) {
            $stmt_customer->bind_param("i", $delete_id);
            $stmt_customer->execute();
            $stmt_customer->close();
        }

        echo "<script>
            alert('Customer permanently deleted successfully.');
            window.location.href = 'recycle_customers.php';
        </script>";
        exit;
    } else {
        echo "<script>
            alert('Invalid customer ID!');
            window.location.href = 'recycle_customers.php';
        </script>";
        exit;
    }
}

$result = $conn->query("SELECT * FROM customers WHERE is_deleted = 1 ORDER BY id DESC");
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<link rel="stylesheet" href="assets/css/recycle_services.css">

<div class="main-content">
    <h3 class="page-title mb-4">
        <i class="fas fa-recycle me-2" style="color:#d4af37;"></i> Recycle Bin — Deleted Customers
    </h3>

    <div class="card p-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Address</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($result->num_rows > 0): $i=1; ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $i ?></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['phone']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= htmlspecialchars($row['address']) ?></td>
                            <td>
                                <a href='restore_customer.php?id=<?= $row['id'] ?>' class="action-btn restore">
                                    <i class="fas fa-undo"></i> Restore
                                </a>

                                <a href='recycle_customers.php?delete_id=<?= $row['id'] ?>' 
                                   class="action-btn delete"
                                   onclick="return confirm('Are you sure you want to permanently delete this customer and all their services?');">
                                   <i class="fas fa-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                        <?php $i++; endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-muted text-center">No deleted customers found.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
