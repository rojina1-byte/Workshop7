<?php
session_start();
include "db.php";

if (isset($_POST['login'])) {
    $student_id = $_POST['student_id'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM students WHERE student_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['logged_in'] = true;
            $_SESSION['name'] = $row['name'];
            header("Location: dashboard.php");
        } else {
            $error = "Wrong password";
        }
    } else {
        $error = "Student not found";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<style>
body {
    font-family: Arial;
    background-color: #f2f2f2;
}
.container {
    width: 300px;
    margin: 100px auto;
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
    background: #007bff;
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
<h3>Login</h3>

<?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

<form method="post">
    <input type="text" name="student_id" placeholder="Student ID" required>
    <input type="password" name="password" placeholder="Password" required>
    <button name="login">Login</button>
</form>
</div>
</body>
</html>
