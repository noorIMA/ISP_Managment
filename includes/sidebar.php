<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$role = $_SESSION['role'] ?? 'user'; 
?>
<div class="sidebar">
    <a href="dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">
        <img src="https://cdn-icons-png.flaticon.com/128/17580/17580370.png" alt="Dashboard" style="width:20px; height:20px; margin-right:5px;">
        Dashboard
    </a>

    <a href="customers.php" class="<?= basename($_SERVER['PHP_SELF']) == 'customers.php' ? 'active' : '' ?>">
        <img src="https://cdn-icons-png.flaticon.com/128/8898/8898825.png" alt="Customers" style="width:20px; height:20px; margin-right:5px;">
        Customers
    </a>

    <a href="add_customers.php" class="<?= basename($_SERVER['PHP_SELF']) == 'add_customers.php' ? 'active' : '' ?>">
        <img src="https://cdn-icons-png.flaticon.com/128/2444/2444467.png" alt="Add Customers" style="width:20px; height:20px; margin-right:5px;">
        Add Customers
    </a>

    <a href="services.php" class="<?= basename($_SERVER['PHP_SELF']) == 'services.php' ? 'active' : '' ?>">
        <img src="https://cdn-icons-png.flaticon.com/128/9602/9602665.png" alt="Services" style="width:20px; height:20px; margin-right:5px;">
        Services
    </a>

    <?php if ($role === 'admin'): ?>
        <a href="add_services.php" class="<?= basename($_SERVER['PHP_SELF']) == 'add_services.php' ? 'active' : '' ?>">
            <img src="https://cdn-icons-png.flaticon.com/128/15227/15227408.png" alt="Add Services" style="width:20px; height:20px; margin-right:5px;">
            Add Services
        </a>

        <a href="invoices.php" class="<?= basename($_SERVER['PHP_SELF']) == 'invoices.php' ? 'active' : '' ?>">
            <img src="https://cdn-icons-png.flaticon.com/128/679/679871.png" alt="Invoices" style="width:20px; height:20px; margin-right:5px;">
            Invoices
        </a>

        <a href="recycle_customers.php" class="<?= basename($_SERVER['PHP_SELF']) == 'recycle_customers.php' ? 'active' : '' ?>">
            <img src="https://cdn-icons-png.flaticon.com/128/1828/1828615.png" alt="Recycle Customers" style="width:20px; height:20px; margin-right:5px;">
            Recycle Customers
        </a>

        <a href="recycle_services.php" class="<?= basename($_SERVER['PHP_SELF']) == 'recycle_services.php' ? 'active' : '' ?>">
            <img src="https://cdn-icons-png.flaticon.com/128/12413/12413461.png" alt="Recycle Services" style="width:20px; height:20px; margin-right:5px;">
            Recycle Services
        </a>
    <?php endif; ?>
</div>
