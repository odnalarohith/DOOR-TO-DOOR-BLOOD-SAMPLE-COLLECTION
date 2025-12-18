<?php
session_start();

// Database connection
$servername = "localhost";
$username = "root"; // XAMPP default
$password = "";     // XAMPP default password empty
$dbname = "bloodtest";
$port = 3307;

$conn = new mysqli('localhost', 'root', '', 'bloodtest', 3307);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Get form data safely
$fullname = trim($_POST['fullname']);
$email = trim($_POST['email']);
$password = trim($_POST['password']);
$confirm_password = trim($_POST['confirm_password']);
$is_admin = isset($_POST['is_admin']) ? (int)$_POST['is_admin'] : 0; // NEW

// Password match check
if ($password !== $confirm_password) {
    echo "<script>alert('Passwords do not match!'); window.history.back();</script>";
    exit();
}

// Check if user already exists
$checkUser = $conn->prepare("SELECT * FROM users WHERE email = ?");
$checkUser->bind_param("s", $email);
$checkUser->execute();
$result = $checkUser->get_result();

if ($result->num_rows > 0) {
    echo "<script>alert('User already registered! Please login.'); window.location.href='login.html';</script>";
    exit();
}

// Hash password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Insert new user with is_admin
$stmt = $conn->prepare("INSERT INTO users (fullname, email, password, is_admin) VALUES (?, ?, ?, ?)");
$stmt->bind_param("sssi", $fullname, $email, $hashed_password, $is_admin);

if ($stmt->execute()) {
    // Auto-login after registration
    $_SESSION['user_id'] = $stmt->insert_id;
    $_SESSION['fullname'] = $fullname;
    $_SESSION['email'] = $email;
    $_SESSION['is_admin'] = $is_admin;

    // Redirect based on role
    if ($is_admin === 1) {
        echo "<script>alert('Admin registration successful!'); window.location.href='admin_dashboard.php';</script>";
    } else {
        echo "<script>alert('Registration successful!'); window.location.href='home.html';</script>";
    }
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
