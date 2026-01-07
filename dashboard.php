<?php
require "config/database.php";
if (!isset($_SESSION['user'])) {
    header("Location: auth/login.php");
}
?>

<h2>Halo, <?= $_SESSION['user']['nama']; ?></h2>
<a href="auth/logout.php">Logout</a>
