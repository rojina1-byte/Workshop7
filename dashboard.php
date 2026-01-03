<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}

$theme = $_COOKIE['theme'] ?? "light";
?>

<!DOCTYPE html>
<html>
<head>
<style>
body {
    font-family: Arial;
    background-color: <?= $theme == "dark" ? "#121212" : "#ffffff" ?>;
    color: <?= $theme == "dark" ? "#ffffff" : "#000000" ?>;
}
.box {
    width: 400px;
    margin: 80px auto;
    padding: 20px;
    border-radius: 8px;
    background: <?= $theme == "dark" ? "#1e1e1e" : "#f5f5f5" ?>;
}
a {
    display: block;
    margin: 10px 0;
}
</style>
</head>

<body>
<div class="box">
<h2>Welcome, <?= $_SESSION['name']; ?></h2>

<a href="preference.php">Change Theme</a>
<a href="logout.php">Logout</a>
</div>
</body>
</html>
