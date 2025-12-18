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

if (isset($_GET['token'])) {
    $token = $_GET['token'];
    $stmt = $conn->prepare("SELECT * FROM users WHERE reset_token=? AND reset_expires > NOW()");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $newPassword = password_hash($_POST['password'], PASSWORD_DEFAULT);

            $update = $conn->prepare("UPDATE users SET password=?, reset_token=NULL, reset_expires=NULL WHERE reset_token=?");
            $update->bind_param("ss", $newPassword, $token);
            $update->execute();

            echo "<script>alert('Password reset successful!'); window.location.href='login.html';</script>";
        }
        ?>
        <form method="POST">
            <h2>Reset Password</h2>
            <label>New Password:</label><br>
            <input type="password" name="password" required><br><br>
            <button type="submit">Update Password</button>
        </form>
        <?php
    } else {
        echo "<script>alert('Invalid or expired token!'); window.location.href='login.html';</script>";
    }
}
?>
