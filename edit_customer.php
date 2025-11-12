<?php
include 'auth_check.php'; 
include 'includes/header.php';
include 'includes/navbar.php';
include 'includes/sidebar.php';
include 'config.php';

$id = $_GET['id'] ?? 0;

$stmt = $conn->prepare("SELECT * FROM customers WHERE id = ? AND is_deleted = 0");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$customer = $result->fetch_assoc();

$customer_services = [];
if ($customer) {
    $cs_result = $conn->query("SELECT service_id FROM customer_services WHERE customer_id = $id");
    while ($row = $cs_result->fetch_assoc()) {
        $customer_services[] = $row['service_id'];
    }
}

if (isset($_POST['update_customer'])) {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);
    $status = trim($_POST['status']);
    $services = $_POST['services'] ?? [];

    if (empty($name) || empty($phone) || empty($email) || empty($status) || empty($services)) {
        echo "<script>alert('Please fill in all required fields and select at least one service.');</script>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Please enter a valid email address.');</script>";
    } else {
        $status_db = strtolower($status); // online أو offline

        $update = $conn->prepare("UPDATE customers SET name=?, phone=?, email=?, address=?, status=? WHERE id=?");
        $update->bind_param("sssssi", $name, $phone, $email, $address, $status_db, $id);

        if ($update->execute()) {
            $conn->query("DELETE FROM customer_services WHERE customer_id = $id");

            foreach ($services as $service_id) {
                $stmt_service = $conn->prepare("INSERT INTO customer_services (customer_id, service_id, status) VALUES (?, ?, ?)");
                $stmt_service->bind_param("iis", $id, $service_id, $status_db);
                $stmt_service->execute();
            }

            echo "<script>
                    alert('Customer updated successfully!');
                    window.location.href = 'customers.php';
                  </script>";
        } else {
            echo "<script>alert('Error updating customer!');</script>";
        }
    }
}
?>

<link rel="stylesheet" href="assets/css/editCustomer.css">

<div class="main-content">
    <div class="container-fluid">
        <h2 class="mb-4 fw-bold text-dark">Edit Customer</h2>

        <?php if ($customer): ?>
        <div class="card shadow-sm p-4 rounded-4">
            <form method="POST">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($customer['name']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                        <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($customer['phone']) ?>" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Email Address <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($customer['email']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Services <span class="text-danger">*</span></label>
                        <div class="border p-2 rounded" style="max-height: 200px; overflow-y: auto;">
                            <?php
                            $services_list = $conn->query("SELECT * FROM services WHERE is_deleted = 0 ORDER BY name ASC");
                            while ($srv = $services_list->fetch_assoc()):
                                $checked = in_array($srv['id'], $customer_services) ? 'checked' : '';
                            ?>
                                <div class="form-check mb-1">
                                    <input class="form-check-input" type="checkbox" name="services[]" value="<?= $srv['id'] ?>" id="service_<?= $srv['id'] ?>" <?= $checked ?>>
                                    <label class="form-check-label" for="service_<?= $srv['id'] ?>">
                                        <?= htmlspecialchars($srv['name']) ?> (<?= htmlspecialchars($srv['speed']) ?>)
                                    </label>
                                </div>
                            <?php endwhile; ?>
                        </div>
                        <small class="text-muted">Select one or more services for this customer</small>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control" rows="2"><?= htmlspecialchars($customer['address']) ?></textarea>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select" required>
                            <option value="Online" <?= $customer['status'] === 'online' ? 'selected' : '' ?>>Online</option>
                            <option value="Offline" <?= $customer['status'] === 'offline' ? 'selected' : '' ?>>Offline</option>
                        </select>
                    </div>
                </div>

                <div class="text-end">
                    <button type="submit" name="update_customer" class="btn btn-gold px-4">
                        <i class="fa fa-save"></i> Update
                    </button>
                    <a href="customers.php" class="btn btn-secondary ms-2">
                        <i class="fa fa-arrow-left"></i> Back
                    </a>
                </div>
            </form>
        </div>
        <?php else: ?>
            <div class="alert alert-danger">Customer not found.</div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
