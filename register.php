<?php
include "db.php";

if (isset($_POST['register'])) {
    $student_id = $_POST['student_id'];
    $name = $_POST['name'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $sql = "INSERT INTO students (student_id, name, password) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $student_id, $name, $password);

    if ($stmt->execute()) {
        header("Location: login.php");
    } else {
        $error = "Registration failed";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<style>
body {
    font-family: Arial;
    background: #e9ecef;
}
.container {
    width: 350px;
    margin: 80px auto;
    padding: 20px;
    background: white;
    border-radius: 8px;
}
input, button {
    width: 100%;
    padding: 8px;
    margin: 6px 0;
}
button {
    background: green;
    color: white;
    border: none;
}
.error {
    color: red;
}
</style>
</head>

<body>
<div class="container">
<h3>Register</h3>

<?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

<form method="post">
    <input type="text" name="student_id" placeholder="Student ID" required>
    <input type="text" name="name" placeholder="Name" required>
    <input type="password" name="password" placeholder="Password" required>
    <button name="register">Register</button>
</form>
</div>
</body>
</html>
