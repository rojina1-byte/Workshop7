<!DOCTYPE html>
<html>
<head>
<style>
body {
    font-family: Arial;
    background: #ddd;
}
.container {
    width: 300px;
    margin: 100px auto;
    padding: 20px;
    background: white;
    border-radius: 8px;
}
select, button {
    width: 100%;
    padding: 8px;
    margin-top: 10px;
}
</style>
</head>

<body>
<div class="container">
<form method="post">
    <select name="theme">
        <option value="light">Light Mode</option>
        <option value="dark">Dark Mode</option>
    </select>
    <button>Save</button>
</form>
</div>

<?php
if (isset($_POST['theme'])) {
    setcookie("theme", $_POST['theme'], time() + (86400 * 30));
    header("Location: dashboard.php");
}
?>
</body>
</html>
