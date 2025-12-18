<?php
session_start();

// ✅ Restrict access to admin only
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit;
}

// ✅ Database Connection
$conn = new mysqli("localhost", "root", "", "bloodtest", 3307);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ----------------- Handle Technician Assignment -----------------
if (isset($_POST['assign_technician'])) {
    $booking_id = $_POST['booking_id'];
    $tech_id = $_POST['technician_id'];

    $stmt = $conn->prepare("UPDATE bookings SET technician_id=? WHERE id=?");
    $stmt->bind_param("ii", $tech_id, $booking_id);
    $stmt->execute();
    $stmt->close();

    echo "<script>alert('Technician assigned successfully!'); window.location.href='admin_panel.php';</script>";
    exit;
}

// ----------------- Handle Report Upload -----------------
if (isset($_POST['upload_report'])) {
    $booking_id = $_POST['booking_id'];

    if (isset($_FILES['report_file']) && $_FILES['report_file']['error'] === 0) {
        $file_name = $_FILES['report_file']['name'];
        $file_tmp = $_FILES['report_file']['tmp_name'];

        if (!is_dir('reports')) {
            mkdir('reports', 0777, true);
        }

        $target_file = 'reports/' . time() . '_' . basename($file_name);

        if (move_uploaded_file($file_tmp, $target_file)) {
            $stmt = $conn->prepare("INSERT INTO reports (booking_id, report_file, uploaded_at) VALUES (?, ?, NOW())");
            $stmt->bind_param("is", $booking_id, $target_file);
            $stmt->execute();
            $stmt->close();

            $stmt2 = $conn->prepare("UPDATE bookings SET status='Completed' WHERE id=?");
            $stmt2->bind_param("i", $booking_id);
            $stmt2->execute();
            $stmt2->close();

            echo "<script>alert('Report uploaded successfully!'); window.location.href='admin_panel.php';</script>";
            exit;
        } else {
            echo "<script>alert('File upload failed!');</script>";
        }
    } else {
        echo "<script>alert('Please select a file.');</script>";
    }
}

// ----------------- Handle Status Update -----------------
if (isset($_POST['update_status'])) {
    $booking_id = $_POST['booking_id'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE bookings SET status=? WHERE id=?");
    $stmt->bind_param("si", $status, $booking_id);
    $stmt->execute();
    $stmt->close();

    echo "<script>alert('Booking status updated!'); window.location.href='admin_panel.php';</script>";
    exit;
}

// ----------------- Analytics -----------------
$totalBookings = $conn->query("SELECT COUNT(*) AS total FROM bookings")->fetch_assoc()['total'];
$pendingCount = $conn->query("SELECT COUNT(*) AS c FROM bookings WHERE status='Pending'")->fetch_assoc()['c'];
$completedCount = $conn->query("SELECT COUNT(*) AS c FROM bookings WHERE status='Completed'")->fetch_assoc()['c'];

// ----------------- Fetch Bookings -----------------
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$filter = isset($_GET['filter']) ? $conn->real_escape_string($_GET['filter']) : '';

$query = "
    SELECT b.id, b.user_id, b.fullname, b.test_name, b.booking_date, b.status, 
           t.name AS tech_name, r.report_file
    FROM bookings b
    LEFT JOIN technicians t ON b.technician_id = t.id
    LEFT JOIN reports r ON b.id = r.booking_id
    WHERE (b.fullname LIKE '%$search%' OR b.test_name LIKE '%$search%')
";

if ($filter != '') {
    $query .= " AND b.status = '$filter'";
}

$bookings = $conn->query($query);
$technicians = $conn->query("SELECT * FROM technicians WHERE status='available'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Panel | BloodTest Management</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: #f4f6f9;
    margin: 0;
    padding: 0;
}
header {
    background: #007BFF;
    color: white;
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
header h1 {
    font-size: 22px;
    margin: 0;
}
.logout {
    background: #dc3545;
    color: white;
    padding: 8px 15px;
    text-decoration: none;
    border-radius: 6px;
}
.logout:hover { background: #b52a37; }
.dashboard {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin: 20px auto;
    flex-wrap: wrap;
}
.card {
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    text-align: center;
    width: 200px;
}
.card h3 {
    margin: 10px 0 5px;
}
.search-bar {
    display: flex;
    justify-content: center;
    margin: 15px 0;
    gap: 10px;
    flex-wrap: wrap;
}
.search-bar input, .search-bar select {
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 6px;
}
.search-bar button {
    background: #007BFF;
    color: white;
    border: none;
    padding: 8px 15px;
    border-radius: 6px;
    cursor: pointer;
}
.search-bar button:hover { background: #0056b3; }
table {
    width: 95%;
    margin: 20px auto;
    border-collapse: collapse;
    background: white;
    border-radius: 10px;
    overflow: hidden;
}
th {
    background: #007BFF;
    color: white;
    padding: 10px;
}
td {
    padding: 10px;
    border-bottom: 1px solid #ddd;
    text-align: center;
}
td form {
    display: inline-block;
}
button {
    background: #28a745;
    color: white;
    border: none;
    padding: 5px 10px;
    border-radius: 6px;
    cursor: pointer;
}
button:hover { background: #218838; }
@media (max-width: 768px) {
    table { font-size: 12px; }
    .card { width: 45%; }
}
</style>
</head>
<body style="background-image: url('lab2.jpg'); background-size: cover; background-position: center center; background-repeat: no-repeat; background-attachment: fixed; min-height: 100vh;">

<header>
    <h1>🩸 Admin Panel - Blood Test Management</h1>
    <!-- ✅ Updated Logout to point to logout.php (redirects to home) -->
    <a href="logout.php" class="logout">Logout</a>
</header>

<!-- Dashboard Cards -->
<div class="dashboard">
    <div class="card" style="border-top:4px solid #007BFF;">
        <h3>Total Bookings</h3>
        <p><b><?= $totalBookings ?></b></p>
    </div>
    <div class="card" style="border-top:4px solid #ffc107;">
        <h3>Pending</h3>
        <p><b><?= $pendingCount ?></b></p>
    </div>
    <div class="card" style="border-top:4px solid #28a745;">
        <h3>Completed</h3>
        <p><b><?= $completedCount ?></b></p>
    </div>
</div>

<!-- Search and Filter -->
<form class="search-bar" method="GET">
    <input type="text" name="search" placeholder="Search by name/test..." value="<?= htmlspecialchars($search) ?>">
    <select name="filter">
        <option value="">All Status</option>
        <option value="Pending" <?= $filter=='Pending'?'selected':'' ?>>Pending</option>
        <option value="Completed" <?= $filter=='Completed'?'selected':'' ?>>Completed</option>
    </select>
    <button type="submit">Search</button>
</form>

<!-- Bookings Table -->
<table>
<tr>
    <th>ID</th>
    <th>Full Name</th>
    <th>Test</th>
    <th>Date</th>
    <th>Status</th>
    <th>Technician</th>
    <th>Assign</th>
    <th>Report</th>
    <th>Update</th>
</tr>

<?php while($row = $bookings->fetch_assoc()): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= htmlspecialchars($row['fullname']) ?></td>
    <td><?= htmlspecialchars($row['test_name']) ?></td>
    <td><?= $row['booking_date'] ?></td>
    <td><?= $row['status'] ?></td>
    <td><?= $row['tech_name'] ?? 'Not Assigned' ?></td>

    <!-- Assign Technician -->
    <td>
        <form method="POST">
            <input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
            <select name="technician_id" required>
                <option value="">Select</option>
                <?php 
                mysqli_data_seek($technicians, 0);
                while($tech = $technicians->fetch_assoc()): ?>
                    <option value="<?= $tech['id'] ?>"><?= htmlspecialchars($tech['name']) ?></option>
                <?php endwhile; ?>
            </select>
            <button name="assign_technician">Assign</button>
        </form>
    </td>

    <!-- Report Upload or Download -->
    <td>
        <?php if ($row['report_file']): ?>
            <a href="<?= $row['report_file'] ?>" download style="color:#007BFF;">Download</a>
        <?php else: ?>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
                <input type="file" name="report_file" accept=".pdf,.jpg,.png" required>
                <button name="upload_report">Upload</button>
            </form>
        <?php endif; ?>
    </td>

    <!-- Status Update -->
    <td>
        <form method="POST">
            <input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
            <select name="status" required>
                <option value="Pending" <?= $row['status']=='Pending'?'selected':'' ?>>Pending</option>
                <option value="Completed" <?= $row['status']=='Completed'?'selected':'' ?>>Completed</option>
            </select>
            <button name="update_status">Update</button>
        </form>
    </td>
</tr>
<?php endwhile; ?>
</table>

</body>
</html>
