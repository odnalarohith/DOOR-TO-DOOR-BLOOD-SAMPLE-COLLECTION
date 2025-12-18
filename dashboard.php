<?php
session_start();

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bloodtest";
$port = 3307;

$conn = new mysqli($servername, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Get user details from session
$userId = $_SESSION['user_id'] ?? 0;
$userName = $_SESSION['fullname'] ?? '';
$userEmail = $_SESSION['email'] ?? '';
$userRole = $_SESSION['role'] ?? 'Patient';

if (!$userId) {
    header("Location: login.php");
    exit();
}

// Fetch bookings of this user
$bookingsQuery = "SELECT id, test_name, booking_date, booking_time, status, created_at 
                  FROM bookings 
                  WHERE user_id='$userId' 
                  ORDER BY booking_date DESC, booking_time DESC";
$bookingsResult = $conn->query($bookingsQuery);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Dashboard - BloodTest Online</title>
  <link rel="stylesheet" href="dashboard.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body { margin: 0; font-family: Arial, sans-serif; display: flex; }
    .sidebar { width: 250px; background: #2c3e50; color: white; min-height: 100vh; padding: 20px; box-sizing: border-box; }
    .sidebar h2 { text-align: center; margin-bottom: 20px; color: #f39c12; }
    .user-info { background: #34495e; padding: 15px; border-radius: 10px; margin-bottom: 20px; }
    .user-info p { margin: 8px 0; font-size: 14px; }
    .sidebar a { display: block; text-decoration: none; color: white; padding: 10px; margin: 5px 0; border-radius: 5px; transition: 0.3s; }
    .sidebar a:hover { background: #f39c12; color: #2c3e50; }
    .main-content { flex: 1; padding: 30px; background: #ecf0f1; }
    .main-content h1 { color: #2c3e50; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0px 2px 8px rgba(0,0,0,0.1); }
    table th, table td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
    table th { background: #2c3e50; color: white; }
    .status-pending { color: orange; font-weight: bold; }
    .status-completed { color: green; font-weight: bold; }
    .status-cancelled { color: red; font-weight: bold; }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <h2><i class="fas fa-tint"></i> Dashboard</h2>
    
    <!-- User Info -->
    <div class="user-info">
      <h3>Welcome, <?php echo htmlspecialchars($userName); ?>!</h3>
      <p><strong>Name:</strong> <?php echo htmlspecialchars($userName); ?></p>
      <p><strong>Email:</strong> <?php echo htmlspecialchars($userEmail); ?></p>
      <p><strong>Role:</strong> <?php echo htmlspecialchars($userRole); ?></p>
    </div>

    <!-- Navigation -->
    <a href="booking.php"><i class="fas fa-calendar-check"></i> Book a Test</a>
    <a href="reports.html"><i class="fas fa-file-medical"></i> My Reports</a>
    <a href="tracking.php"><i class="fas fa-map-marker-alt"></i> Track Booking</a>
    <a href="services.html"><i class="fas fa-list"></i> Services</a>
    
    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <h1>Dashboard</h1>
    <p>Here you can view your booking history, download reports, and track your test status.</p>

    <h2>My Bookings</h2>
    <table>
      <tr>
        <th>ID</th>
        <th>Test Name</th>
        <th>Date</th>
        <th>Time</th>
        <th>Status</th>
        <th>Booked On</th>
      </tr>
      <?php if ($bookingsResult->num_rows > 0): ?>
        <?php while($row = $bookingsResult->fetch_assoc()): ?>
          <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['test_name']); ?></td>
            <td><?php echo $row['booking_date']; ?></td>
            <td><?php echo $row['booking_time']; ?></td>
            <td class="status-<?php echo strtolower($row['status']); ?>">
              <?php echo ucfirst($row['status']); ?>
            </td>
            <td><?php echo $row['created_at']; ?></td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr>
          <td colspan="6" style="text-align:center;">No bookings found.</td>
        </tr>
      <?php endif; ?>
    </table>
  </div>

</body>
</html>

<?php $conn->close(); ?>
