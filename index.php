<?php
session_start();


if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}

echo "Xoş gəldin, " . $_SESSION["user"];
?>

<br><br>
<a href="logout.php">Çıxış et</a>
