<?php
session_start();

// ✅ Protect page — only admins
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit;
}

// Database connection
$conn = new mysqli("localhost", "root", "", "bloodtest", 3307);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle report upload
if (isset($_POST['upload'])) {
    $booking_id = $_POST['booking_id'];

    if (isset($_FILES['report_file']) && $_FILES['report_file']['error'] === 0) {
        $file_name = $_FILES['report_file']['name'];
        $file_tmp = $_FILES['report_file']['tmp_name'];

        // Create reports folder if not exists
        if (!is_dir('reports')) {
            mkdir('reports', 0777, true);
        }

        $target_file = 'reports/' . time() . '_' . basename($file_name);

        if (move_uploaded_file($file_tmp, $target_file)) {
            // Insert into reports table
            $stmt = $conn->prepare("INSERT INTO reports (booking_id, report_file) VALUES (?, ?)");
            $stmt->bind_param("is", $booking_id, $target_file);
            if ($stmt->execute()) {
                echo "<script>alert('Report uploaded successfully!'); window.location.href='admin_upload_report.php';</script>";
            } else {
                echo "Database error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            echo "<script>alert('Failed to upload file.');</script>";
        }
    } else {
        echo "<script>alert('Please select a file to upload.');</script>";
    }
}

// Fetch all completed bookings (example: status = 'Completed')
$bookings = $conn->query("SELECT b.id, b.fullname, b.test_name, b.booking_date 
                          FROM bookings b 
                          WHERE b.status='Completed'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Upload Report</title>
<style>
body { font-family: Arial; padding: 20px; }
h1 { text-align: center; }
table { width: 100%; border-collapse: collapse; margin-top: 20px; }
th, td { border:1px solid #ccc; padding:10px; text-align:center; }
button { padding:5px 10px; cursor:pointer; }
form { display:inline; }
.logout { float:right; background:#dc3545; color:white; padding:8px 15px; border-radius:4px; text-decoration:none; }
.logout:hover { background:#c82333; }
</style>
</head>
<body>

<h1>Admin - Upload Reports</h1>
<a href="logout.php" class="logout">Logout</a>

<table>
<tr>
  <th>Booking ID</th>
  <th>User Name</th>
  <th>Test Name</th>
  <th>Booking Date</th>
  <th>Upload Report</th>
</tr>

<?php while($row = $bookings->fetch_assoc()): ?>
<tr>
  <td><?= $row['id'] ?></td>
  <td><?= $row['fullname'] ?></td>
  <td><?= $row['test_name'] ?></td>
  <td><?= $row['booking_date'] ?></td>
  <td>
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
      <input type="file" name="report_file" accept=".pdf,.jpg,.png" required>
      <button type="submit" name="upload">Upload</button>
    </form>
  </td>
</tr>
<?php endwhile; ?>
</table>

</body>
</html>
