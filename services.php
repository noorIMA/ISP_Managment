<?php 
include 'auth_check.php'; 
include 'includes/header.php';
include 'includes/navbar.php';
include 'includes/sidebar.php';
include 'config.php';
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<link rel="stylesheet" href="assets/css/services.css">

<div class="main-content">
    <h3 class="page-title mb-4">
        <i class="fas fa-signal me-2" style="color:#d4af37;"></i> Manage Internet Services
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
                $role = $_SESSION['role'] ?? 'user'; 
                $result = $conn->query("SELECT * FROM services WHERE is_deleted = 0 ORDER BY id DESC");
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
                            <?php if ($role === 'admin'): ?>
                                <a href="edit_service.php?id=<?= $row['id'] ?>" class="action-btn edit">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="delete_service.php?id=<?= $row['id'] ?>" class="action-btn delete"
                                   onclick="return confirm('Are you sure you want to delete this service?')">
                                   <i class="fas fa-trash"></i> Delete
                                </a>
                            <?php else: ?>
                                <span class="text-muted">No actions available</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; else: ?>
                    <tr>
                        <td colspan="6" class="text-muted text-center">No services found.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
