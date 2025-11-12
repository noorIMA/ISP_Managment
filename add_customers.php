<?php
include 'auth_check.php'; 
include 'includes/header.php';
include 'includes/navbar.php';
include 'includes/sidebar.php';
include 'config.php';

if (isset($_POST['add_customer'])) {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);
    $services = $_POST['services'] ?? []; 
    $status = $_POST['status'] ?? 'Offline';

    if (empty($name) || empty($phone) || empty($email) || empty($services)) {
        echo "<script>alert('Please fill in all required fields and select at least one service.');</script>";
    } else {
        $status_db = strtolower($status); // online أو offline

        $stmt = $conn->prepare("INSERT INTO customers (name, phone, email, address, status, is_deleted) VALUES (?, ?, ?, ?, ?, 0)");
        $stmt->bind_param("sssss", $name, $phone, $email, $address, $status);

        if ($stmt->execute()) {
            $customer_id = $stmt->insert_id;

            foreach ($services as $service_id) {
                $stmt_service = $conn->prepare("INSERT INTO customer_services (customer_id, service_id, status) VALUES (?, ?, ?)");
                $stmt_service->bind_param("iis", $customer_id, $service_id, $status_db);
                $stmt_service->execute();
            }

            echo "<script>
                    alert('Customer added successfully with services!');
                    window.location.href = 'customers.php';
                  </script>";
        } else {
            echo "<script>alert('Error adding customer!');</script>";
        }
    }
}
?>

<link rel="stylesheet" href="assets/css/addCustomer.css">

<div class="main-content">
    <div class="container-fluid">
        <h2 class="mb-4 fw-bold text-gold">Add New Customer</h2>

        <div class="card shadow-sm p-4 rounded-4">
            <form method="POST" action="">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Phone Number <span class="text-danger">*</span></label>
                        <input type="text" name="phone" class="form-control" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Services <span class="text-danger">*</span></label>
                        <div class="border p-2 rounded" style="max-height: 200px; overflow-y: auto;">
                            <?php
                            $services_list = $conn->query("SELECT * FROM services WHERE is_deleted = 0 ORDER BY name ASC");
                            while ($srv = $services_list->fetch_assoc()):
                            ?>
                                <div class="form-check mb-1">
                                    <input class="form-check-input" type="checkbox" name="services[]" value="<?= $srv['id'] ?>" id="service_<?= $srv['id'] ?>">
                                    <label class="form-check-label" for="service_<?= $srv['id'] ?>">
                                        <?= htmlspecialchars($srv['name']) ?> (<?= htmlspecialchars($srv['speed']) ?>)
                                    </label>
                                </div>
                            <?php endwhile; ?>
                        </div>
                        <small class="text-muted">Select one or more services for this customer</small>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Address</label>
                        <textarea name="address" class="form-control" rows="2"></textarea>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select" required>
                            <option value="Online">Online</option>
                            <option value="Offline" selected>Offline</option>
                        </select>
                    </div>
                </div>

                <div class="text-end">
                    <button type="submit" name="add_customer" class="btn btn-gold px-4"><i class="fa fa-plus"></i> Add Customer</button>
                    <a href="customers.php" class="btn btn-secondary ms-2"><i class="fa fa-arrow-left"></i> Back</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
