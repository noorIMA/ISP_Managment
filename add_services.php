<?php 
include 'auth_check.php'; 
include 'includes/header.php';
include 'includes/navbar.php';
include 'includes/sidebar.php';
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $speed = trim($_POST['speed']);
    $monthly_price = trim($_POST['monthly_price']);
    $activation_fee = trim($_POST['activation_fee']);

    $stmt = $conn->prepare("INSERT INTO services (name, speed, monthly_price, activation_fee) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssdd", $name, $speed, $monthly_price, $activation_fee);
    $stmt->execute();

    echo "<script>
        alert(' Service added successfully!');
        window.location='services.php';
    </script>";
}
?>
<link rel="stylesheet" href="assets/css/addServices.css">

<div class="main-content" style="margin-left:250px; margin-top:80px;">
    <div class="container py-5">
        <div class="card shadow-lg border-0 mx-auto" style="max-width: 700px; border-radius: 15px;">
            <div class="card-header text-center" style="background-color: #d4af37; color: #fff; border-top-left-radius: 15px; border-top-right-radius: 15px;">
                <h4 class="fw-bold mb-0"><i class='fa fa-plus'></i>
 Add New Service</h4>
            </div>
            <div class="card-body bg-white p-4">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Service Name</label>
                        <input type="text" name="name" class="form-control form-control-lg" placeholder="e.g., Fiber 100 Mbps" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Speed</label>
                        <input type="text" name="speed" class="form-control form-control-lg" placeholder="e.g., 100 Mbps" >
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Monthly Price (IL)</label>
                        <input type="number"  name="monthly_price" class="form-control form-control-lg" placeholder="e.g., 50" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Activation Fee (IL)</label>
                        <input type="number"  name="activation_fee" class="form-control form-control-lg" placeholder="Optional">
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-lg fw-bold px-4" style="background-color:#d4af37; color:white; border-radius:10px;">Save Service</button>
                        <a href="services.php" class="btn btn-lg fw-bold px-4 ms-2" style="background-color:#2b2b2b; color:white; border-radius:10px;">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>



<?php include 'includes/footer.php'; ?>
