<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bloodtest";
$port = 3307;

$conn = new mysqli($servername, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST['email']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $token = bin2hex(random_bytes(32));
        $expires = date("Y-m-d H:i:s", strtotime("+1 hour"));

        $update = $conn->prepare("UPDATE users SET reset_token=?, reset_expires=? WHERE email=?");
        $update->bind_param("sss", $token, $expires, $email);
        $update->execute();

        $resetLink = "http://localhost/appz/reset_password.php?token=$token";

        // Normally you'd send this link via email
        echo "<script>alert('Password reset link: $resetLink'); window.location.href='login.html';</script>";
    } else {
        echo "<script>alert('Email not found!'); window.history.back();</script>";
    }
}
?>
