<?php
session_start();
include 'db.php';

// If user not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Pull user details from session
$user = [
    'id' => $_SESSION['user_id'],
    'fullname' => $_SESSION['fullname'] ?? 'User',
    'email' => $_SESSION['email'] ?? '',
    'phone' => $_SESSION['phone'] ?? 'N/A',
    'role' => $_SESSION['role'] ?? 'Patient',
    'address' => $_SESSION['address'] ?? 'N/A'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Profile - BloodTest Online</title>
  <link rel="stylesheet" href="dashboard.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body { margin: 0; font-family: Arial, sans-serif; display: flex; }
    .sidebar { width: 250px; background: #2c3e50; color: white; min-height: 100vh; padding: 20px; box-sizing: border-box; }
    .sidebar h2 { text-align: center; margin-bottom: 20px; color: #f39c12; }
    .sidebar a { display: block; text-decoration: none; color: white; padding: 10px; margin: 5px 0; border-radius: 5px; transition: 0.3s; }
    .sidebar a:hover { background: #f39c12; color: #2c3e50; }
    .main-content { flex: 1; padding: 30px; background: #ecf0f1; }
    .main-content h1 { color: #2c3e50; }
    .profile-card {
      background: white;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0px 3px 8px rgba(0,0,0,0.1);
      max-width: 500px;
    }
    .profile-card h2 { margin-top: 0; color: #2c3e50; }
    .profile-item { margin: 12px 0; font-size: 16px; }
    .profile-item strong { color: #2c3e50; }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <h2><i class="fas fa-tint"></i> Dashboard</h2>
    <a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
    <a href="booking.html"><i class="fas fa-calendar-check"></i> Book a Test</a>
    <a href="reports.html"><i class="fas fa-file-medical"></i> My Reports</a>
    <a href="tracking.html"><i class="fas fa-map-marker-alt"></i> Track Booking</a>
    <a href="services.html"><i class="fas fa-list"></i> Services</a>
    <a href="profile.php"><i class="fas fa-user"></i> Profile</a>
    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <h1>My Profile</h1>
    <div class="profile-card">
      <h2><?php echo htmlspecialchars($user['fullname']); ?></h2>
      <div class="profile-item"><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></div>
      <div class="profile-item"><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone']); ?></div>
      <div class="profile-item"><strong>Role:</strong> <?php echo htmlspecialchars($user['role']); ?></div>
      <div class="profile-item"><strong>Address:</strong> <?php echo htmlspecialchars($user['address']); ?></div>
    </div>
  </div>

</body>
</html>
