<?php
session_start();
include 'db.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

// Database connection
$conn = new mysqli("localhost", "root", "", "bloodtest", 3307);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$successMessage = "";
$errorMessage = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $test = $_POST['test'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $address = $_POST['address'];
    $user_id = $_SESSION['user_id'];

    // Prevent booking for past or current date
    $today = date('Y-m-d');
    if ($date <= $today) {
        $errorMessage = "❌ You cannot book for today or past dates. Please select a future date.";
    } else {
        $stmt = $conn->prepare("INSERT INTO bookings 
            (user_id, fullname, email, phone, test_name, booking_date, booking_time, address) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssssss", $user_id, $fullname, $email, $phone, $test, $date, $time, $address);

        if ($stmt->execute()) {
            $bookingId = $stmt->insert_id;
            $successMessage = "✅ Booking Successful! Your Reference Number is: <b>$bookingId</b>";
        } else {
            $errorMessage = "❌ Error: " . $stmt->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BloodTest Online - Booking Form</title>
  <link rel="stylesheet" href="blood.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    .success-message, .error-message {
      margin: 15px auto;
      padding: 15px;
      width: 90%;
      max-width: 600px;
      border-radius: 6px;
      font-weight: bold;
      text-align: center;
      animation: fadeIn 0.6s ease-in-out;
    }
    .success-message {
      background-color: #4CAF50;
      color: white;
    }
    .error-message {
      background-color: #e74c3c;
      color: white;
    }
    .back-home {
      display: inline-block;
      margin-top: 15px;
      padding: 10px 18px;
      background-color: #0056b3;
      color: white;
      text-decoration: none;
      border-radius: 5px;
      transition: background 0.3s;
    }
    .back-home:hover {
      background-color: #003d82;
    }
    @keyframes fadeIn {
      from {opacity: 0;}
      to {opacity: 1;}
    }
  </style>
</head>
<body style="background-image: url('lab.jpg'); background-size: cover; background-position: center center; background-repeat: no-repeat; background-attachment: fixed; min-height: 100vh;">

  <!-- Navbar -->
  <header>
    <div class="container">
      <h1 style="color: white;"><i class="fas fa-tint"></i> BloodTest Online</h1>
    </div>
  </header>

  <!-- Success or Error Message (Top) -->
  <?php if ($successMessage): ?>
    <div class="success-message">
      <?php echo $successMessage; ?><br>
      <a href="home.html" class="back-home">🏠 Back to Home</a>
    </div>
  <?php elseif ($errorMessage): ?>
    <div class="error-message"><?php echo $errorMessage; ?></div>
  <?php endif; ?>

  <!-- Booking Form -->
  <section class="booking-form">
    <div class="container">
      <div class="section-title">
        <h2>Book Your Blood Test</h2>
        <p>Please fill in the details below to schedule your test.</p>
      </div>

      <form method="POST" action="booking.php">
        <!-- Patient Info -->
        <div class="form-group">
          <label for="fullname">Full Name</label>
          <input type="text" name="fullname" placeholder="Enter your full name" required>
        </div>

        <div class="form-group">
          <label for="email">Email Address</label>
          <input type="email" name="email" placeholder="Enter your email" required>
        </div>

        <div class="form-group">
          <label for="phone">Phone Number</label>
          <input type="tel" name="phone" placeholder="Enter your phone number" required>
        </div>

        <!-- Test Selection -->
        <div class="form-group">
          <label for="test">Select Test</label>
          <select name="test" required>
            <option value="">-- Select a Test --</option>
            <option>Complete Blood Count (CBC)</option>
            <option>Blood Sugar (Fasting/PP)</option>
            <option>Lipid Profile</option>
            <option>Vitamin D Test</option>
            <option>Thyroid Function Test</option>
            <option>Custom Package</option>
          </select>
        </div>

        <!-- Date & Time -->
        <div class="form-group">
          <label for="date">Preferred Date</label>
          <input type="date" name="date" id="date" required min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>">
        </div>

        <div class="form-group">
          <label for="time">Preferred Time</label>
          <input type="time" name="time" required>
        </div>

        <!-- Location -->
        <div class="form-group">
          <label for="address">Sample Collection Address</label>
          <textarea name="address" rows="3" placeholder="Enter your full address" required></textarea>
        </div>

        <!-- Submit -->
        <button type="submit" class="btn">Confirm Booking</button>
      </form>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <p>&copy; 2025 BloodTest Online. All Rights Reserved.</p>
  </footer>

  <script>
    // Prevent selecting today or past dates dynamically (client-side)
    const dateInput = document.getElementById('date');
    const tomorrow = new Date();
    tomorrow.setDate(tomorrow.getDate() + 1);
    const minDate = tomorrow.toISOString().split('T')[0];
    dateInput.setAttribute('min', minDate);
  </script>
</body>
</html>
