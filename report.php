<?php
session_start();

// ✅ Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit;
}

// ✅ Database Connection
$conn = new mysqli("localhost", "root", "", "bloodtest", 3307);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];

// ✅ Fetch reports
$query = "
    SELECT 
        b.id AS booking_id,
        b.test_name,
        b.booking_date,
        b.status,
        r.report_file,
        r.uploaded_at
    FROM bookings b
    LEFT JOIN reports r ON b.id = r.booking_id
    WHERE b.user_id = ?
    ORDER BY b.booking_date DESC
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Reports | BloodTest Online</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
/* ---------- GLOBAL ---------- */
* { box-sizing: border-box; }
body {
    font-family: 'Segoe UI', sans-serif;
    background: #f4f6f9;
    margin: 0;
    padding: 0;
}
header {
    background: #e23744;
    color: white;
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
header h1 {
    font-size: 22px;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}
.nav-buttons {
    display: flex;
    gap: 10px;
}
.logout, .home-btn {
    background: white;
    color: #e23744;
    padding: 8px 15px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 600;
    transition: 0.3s;
}
.logout:hover, .home-btn:hover {
    background: #f1f1f1;
}

/* ---------- CONTAINER ---------- */
.container {
    width: 90%;
    max-width: 1100px;
    margin: 40px auto;
    background: white;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}
h2 {
    text-align: center;
    color: #e23744;
    margin-bottom: 25px;
}

/* ---------- TABLE ---------- */
.table-container {
    overflow-x: auto;
}
table {
    width: 100%;
    border-collapse: collapse;
    border-radius: 8px;
    overflow: hidden;
}
th {
    background: #e23744;
    color: white;
    padding: 12px;
    text-align: center;
}
td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #eee;
}
tr:hover td {
    background: #f9f9f9;
}

/* ---------- STATUS ---------- */
.status {
    padding: 6px 12px;
    border-radius: 20px;
    color: white;
    font-size: 13px;
    font-weight: bold;
    text-transform: capitalize;
}
.status.Pending { background: #ffc107; color: #333; }
.status.Completed { background: #28a745; }
.status.Cancelled { background: #dc3545; }

/* ---------- BUTTON ---------- */
.download {
    background: #007BFF;
    color: white;
    padding: 7px 14px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 14px;
    transition: 0.3s;
}
.download:hover {
    background: #0056b3;
}
.no-report {
    text-align: center;
    padding: 25px;
    color: #777;
}

/* ---------- RESPONSIVE ---------- */
@media (max-width: 768px) {
    header h1 { font-size: 18px; }
    .nav-buttons { flex-direction: column; }
    th, td { font-size: 13px; padding: 10px; }
}
</style>
</head>
<body style="background-image: url('lab.jpg'); background-size: cover; background-position: center center; background-repeat: no-repeat; background-attachment: fixed; min-height: 100vh;">

<header>
    <h1>🩸 BloodTest Online</h1>
    <div class="nav-buttons">
        <a href="home.html" class="home-btn">🏠 Home</a>
        <a href="logout.php" class="logout">Logout</a>
    </div>
</header>

<div class="container">
    <h2>My Test Reports</h2>

    <div class="table-container">
    <?php if ($result->num_rows > 0): ?>
        <table>
            <tr>
                <th>Booking ID</th>
                <th>Test Name</th>
                <th>Booking Date</th>
                <th>Status</th>
                <th>Uploaded At</th>
                <th>Action</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['booking_id'] ?></td>
                <td><?= htmlspecialchars($row['test_name']) ?></td>
                <td><?= date("d M Y", strtotime($row['booking_date'])) ?></td>
                <td><span class="status <?= htmlspecialchars($row['status']) ?>"><?= htmlspecialchars($row['status']) ?></span></td>
                <td><?= $row['uploaded_at'] ? date("d M Y, h:i A", strtotime($row['uploaded_at'])) : '-' ?></td>
                <td>
                    <?php if (!empty($row['report_file'])): ?>
                        <a href="<?= htmlspecialchars($row['report_file']) ?>" download class="download">⬇ Download</a>
                    <?php else: ?>
                        <span style="color:#999;">Not Available</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <div class="no-report">
            <p>No reports available yet. Please check back later 🕒</p>
        </div>
    <?php endif; ?>
    </div>
</div>

</body>
</html>
<?php
$stmt->close();
$conn->close();
?>
