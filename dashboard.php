<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head><title>Dashboard</title></head>
<body>
    <h1>Selamat Datang, <?php echo $_SESSION['user_email']; ?>!</h1>
    <p>Ini adalah halaman admin.</p>
    <a href="logout.php">Logout</a>
</body>
</html>