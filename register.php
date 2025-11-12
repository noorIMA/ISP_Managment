<?php
session_start();
require_once 'config.php';

$success = '';
$error = '';

if (isset($_POST['register'])) {

    $fullName = trim($_POST["fullName"] ?? '');
    $email = trim($_POST["email"] ?? '');
    $password = $_POST["password"] ?? '';
    $confirm_password = $_POST["confirm_password"] ?? '';

    if (empty($fullName) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = "Please fill in all fields!";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format!";
    }
    elseif ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Email is already registered!";
        } else {
            $checkUsers = $conn->query("SELECT id FROM users");
            $role = ($checkUsers->num_rows == 0) ? 'admin' : 'user';

            $insert = $conn->prepare("INSERT INTO users (fullName, email, password, role) VALUES (?, ?, ?, ?)");
            $insert->bind_param("ssss", $fullName, $email, $hashedPassword, $role);

            if ($insert->execute()) {
                $success = "Registration successful! You can now login.";
            } else {
                $error = "Database error: " . $insert->error;
            }
            $insert->close();
        }
        $stmt->close();
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ISP Management | Register</title>
<link rel="stylesheet" href="../assets/css/login.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.success-box {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
    padding: 15px;
    margin-bottom: 20px;
    border-radius: 5px;
    text-align: center;
}
</style>
</head>
<body class="vh-100 d-flex justify-content-center align-items-center">

<div class="card p-4 w-100 login-card" style="max-width: 400px;">
    <div class="card-body">
        <h2 class="text-center mb-4">Register</h2>

        <?php if (!empty($error)) : ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <?php if (!empty($success)) : ?>
            <div class="success-box">
                <?php echo $success; ?>
                <form method="get" action="login.php" style="margin-top:10px;">
                    <button type="submit" class="btn btn-success btn-sm">Continue to Login</button>
                </form>
            </div>
        <?php endif; ?>

        <?php if (empty($success)) : ?>
        <form method="POST" action="">
            <div class="mb-3">
                <input type="text" name="fullName" class="form-control" placeholder="Full Name" required>
            </div>
            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="Email" required>
            </div>
            <div class="mb-3">
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            <div class="mb-3">
                <input type="password" name="confirm_password" class="form-control" placeholder="Confirm password" required>
            </div>
            <button type="submit" name="register" class="btn w-100 text-white" style="background-color: #d4af37; border: none;">Register</button>
            <p class="text-center mt-3 mb-0">Already have an account? <a href="login.php">Login</a></p>
        </form>
        <?php endif; ?>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
