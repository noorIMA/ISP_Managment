<?php
include 'config.php';

if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);

    $stmt = $conn->prepare("DELETE FROM services WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: recycle_services.php");
    exit;
}
?>

<?php 
include 'auth_check.php'; 
include 'includes/header.php';
include 'includes/navbar.php';
include 'includes/sidebar.php';
include 'config.php';
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

<link rel="stylesheet" href="assets/css/services.css">
<link rel="stylesheet" href="assets/css/recycle_services.css">



<div class="main-content">
    <h3 class="page-title mb-4">
        <i class="fas fa-recycle me-2" style="color:#d4af37;"></i> Recycle Bin — Deleted Services
    </h3>

    <div class="card p-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Service Name</th>
                        <th>Speed</th>
                        <th>Monthly Price</th>
                        <th>Activation Fee</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $result = $conn->query("SELECT * FROM services WHERE is_deleted = 1 ORDER BY id DESC");
                if ($result->num_rows > 0):
                    while ($row = $result->fetch_assoc()):
                ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['speed']) ?></td>
                        <td>₪<?= number_format($row['monthly_price'], 2) ?></td>
                        <td>₪<?= number_format($row['activation_fee'], 2) ?></td>

                        <td>
                            <a href="restore_service.php?id=<?= $row['id'] ?>" class="action-btn restore"
                               onclick="return confirm('Are you sure you want to restore this service?')">
                                <i class="fas fa-undo"></i> Restore
                            </a>

                            <a href="recycle_services.php?delete_id=<?= $row['id'] ?>" class="action-btn delete"
                            onclick="return confirm('Are you sure you want to permanently delete this service?')">
                            <i class="fas fa-trash"></i> Delete
                            </a>

                        </td>
                    </tr>
                <?php endwhile; else: ?>
                    <tr>
                        <td colspan="6" class="text-muted text-center">No deleted services found.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
