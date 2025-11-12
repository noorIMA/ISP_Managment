<?php
session_start();

$firstName = isset($_SESSION['name']) ? explode(' ', $_SESSION['name'])[0] : 'Guest';
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm fixed-top">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <div class="container-fluid">
        <button class="sidebar-toggle">&#9776;</button>

        <a class="navbar-brand d-flex align-items-center" href="#">
            <img src="https://cdn-icons-png.flaticon.com/128/17313/17313299.png" 
                 alt="Logo" width="40" height="40" class="me-2 rounded-circle">
            <span class="fw-bold text-gold">ISP Management</span>
        </a>

        <div class="collapse navbar-collapse justify-content-end">
            <ul class="navbar-nav align-items-center">
                <li class="nav-item me-3">
                    <a class="nav-link text-gold" href="dashboard.php">
                        <img src="https://cdn-icons-png.flaticon.com/128/17580/17580370.png" 
                             alt="Dashboard" style="width:20px; height:20px; margin-right:5px;">
                        Dashboard
                    </a>
                </li>

                <li class="nav-item dropdown me-3">
                    <a class="nav-link dropdown-toggle text-gold" href="#" id="userDropdown" 
                       role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="https://cdn-icons-png.flaticon.com/128/16781/16781176.png" 
                             alt="User" style="width:20px; height:20px; margin-right:5px;">
                        <?php echo htmlspecialchars($firstName, ENT_QUOTES, 'UTF-8'); ?>
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        
                        <li>
                            <a class="dropdown-item text-danger" href="logout.php">
                                <i class="fa-solid fa-right-from-bracket me-2"></i>Logout
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<style>
.text-gold {
    color: #d4af37 !important;
}
.text-gold:hover {
    color: #e6c65c !important;
}
.sidebar-toggle {
    font-size: 24px;
    background: none;
    border: none;
    color: #d4af37;
    cursor: pointer;
}
</style>
