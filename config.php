<?php
$host = "localhost";
$user = "root";
$passwrd = "";
$database = "isp_manage";

$conn = new mysqli($host, $user, $passwrd, $database);

if ($conn->connect_error) {
    echo "<script>console.error('Connection failed: " . addslashes($conn->connect_error) . "');</script>";
} else {
   // echo "<script>console.log('Connection is successful :)');</script>";
}
?>
