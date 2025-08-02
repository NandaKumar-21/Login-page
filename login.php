<?php
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT password FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();

    $stmt->bind_result($hashed_password);
    if ($stmt->fetch() && password_verify($password, $hashed_password)) {
        header("Location: welcome.html");
    } else {
       echo "<script>alert('Invalid credentials'); window.location.href='index.html';</script>";
    }

    $stmt->close();
}
$conn->close();
?>
