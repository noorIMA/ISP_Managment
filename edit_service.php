<?php
include 'auth_check.php'; 
include 'includes/header.php';
include 'includes/navbar.php';
include 'includes/sidebar.php';
include 'config.php';

if (!isset($_GET['id'])) {
    echo "<script>alert('Service ID missing.'); window.location='services.php';</script>";
    exit;
}

$id = intval($_GET['id']);
$result = $conn->query("SELECT * FROM services WHERE id = $id");
$service = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $speed = trim($_POST['speed']);
    $monthly_price = trim($_POST['monthly_price']);
    $activation_fee = trim($_POST['activation_fee']);

    $stmt = $conn->prepare("UPDATE services SET name=?, speed=?, monthly_price=?, activation_fee=? WHERE id=?");
    $stmt->bind_param("ssddi", $name, $speed, $monthly_price, $activation_fee, $id);
    $stmt->execute();

    echo "<script>alert('✅ Service updated successfully!'); window.location='services.php';</script>";
}
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

<link rel="stylesheet" href="assets/css/editService.css">


<div class="main-content">
    <div class="container py-5">
        <div class="card shadow-lg mx-auto" style="max-width:700px;">
            <div class="card-header text-center">
                <i class="fas fa-edit me-2"></i> Edit Service
            </div>
            <div class="card-body bg-white p-4">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Service Name</label>
                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($service['name']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Speed</label>
                        <input type="text" name="speed" class="form-control" value="<?= htmlspecialchars($service['speed']) ?>" >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Monthly Price (₪)</label>
                        <input type="number" step="0.01" name="monthly_price" class="form-control" value="<?= htmlspecialchars($service['monthly_price']) ?>" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Activation Fee (₪)</label>
                        <input type="number" step="0.01" name="activation_fee" class="form-control" value="<?= htmlspecialchars($service['activation_fee']) ?>">
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-gold me-2">
                            <i class="fas fa-save me-1"></i> Update
                        </button>
                        <a href="services.php" class="btn btn-cancel">
                            <i class="fas fa-times me-1"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
