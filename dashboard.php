<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
}
?>

<h1>Selamat Datang, <?php echo $_SESSION['user']['username']; ?>!</h1>
<p>Email kamu: <?php echo $_SESSION['user']['email']; ?></p>
<a href="logout.php">Keluar</a>