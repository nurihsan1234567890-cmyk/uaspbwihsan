<form class="form" action="proses/proses_pesan.php" method="POST">
<?php
require "../config/database.php";

if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

$tujuan = $_POST['tujuan'];
$user_id = $_SESSION['user']['id'];

$sql = "INSERT INTO pesanan (user_id, tujuan) VALUES (?,?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("is", $user_id, $tujuan);
$stmt->execute();

echo "Pesanan berhasil. Link PDF akan dikirim.";
