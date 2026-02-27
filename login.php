<?php
$conn = new mysqli("localhost", "root", "", "login_system");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$email = $_POST['email'];
$password = md5($_POST['password']);

$sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h2>Login Successful ✅</h2>";
} else {
    echo "<h2 style='color:red;'>Invalid Email or Password ❌</h2>";
}

$conn->close();
?>
