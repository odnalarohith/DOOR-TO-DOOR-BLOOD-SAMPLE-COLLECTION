<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "bloodtest", 3307);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$booking = null;
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ref = trim($_POST['booking_ref']);
    $email = trim($_POST['email']);

    $stmt = $conn->prepare("SELECT * FROM bookings WHERE id = ? AND email = ?");
    $stmt->bind_param("is", $ref, $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $booking = $result->fetch_assoc();
    } else {
        $error = "❌ No booking found. Please check your Reference Number and Email.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Track Booking - BloodTest Online</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      background-image: url('lab2.jpg');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      background-attachment: fixed;
      font-family: 'Poppins', sans-serif;
      color: #222;
      margin: 0;
      min-height: 100vh;
    }

    header {
      background: rgba(0, 0, 0, 0.7);
      color: #fff;
      padding: 20px;
      text-align: center;
    }

    h1 {
      margin: 0;
      font-size: 28px;
    }

    .container {
      max-width: 700px;
      margin: 50px auto;
      background: rgba(255, 255, 255, 0.9);
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.3);
      animation: fadeIn 0.6s ease-in-out;
    }

    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(20px);}
      to {opacity: 1; transform: translateY(0);}
    }

    h2 {
      text-align: center;
      color: #d32f2f;
      margin-bottom: 20px;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    .form-group {
      display: flex;
      flex-direction: column;
    }

    label {
      font-weight: bold;
      margin-bottom: 5px;
    }

    input {
      padding: 10px;
      border: 1px solid #aaa;
      border-radius: 6px;
      font-size: 16px;
    }

    .btn {
      background: #d32f2f;
      color: white;
      padding: 12px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 16px;
      transition: 0.3s ease;
    }

    .btn:hover {
      background: #b71c1c;
    }

    .error-message {
      background: #f44336;
      color: white;
      padding: 10px;
      border-radius: 6px;
      text-align: center;
      margin-top: 10px;
      animation: fadeIn 0.4s;
    }

    .booking-card {
      margin-top: 25px;
      padding: 20px;
      background: #f5f5f5;
      border-radius: 8px;
      box-shadow: 0 3px 8px rgba(0,0,0,0.2);
      animation: fadeIn 0.5s;
    }

    .booking-card h3 {
      color: #1976d2;
      margin-top: 0;
      text-align: center;
    }

    .booking-card p {
      font-size: 15px;
      line-height: 1.6;
    }

    /* Progress Tracker */
    .tracker {
      display: flex;
      justify-content: space-between;
      margin: 40px 0;
      position: relative;
    }

    .tracker::before {
      content: '';
      position: absolute;
      top: 20px;
      left: 15px;
      right: 15px;
      height: 4px;
      background: #ccc;
      z-index: 1;
    }

    .step {
      position: relative;
      z-index: 2;
      text-align: center;
      flex: 1;
    }

    .step .circle {
      width: 35px;
      height: 35px;
      border-radius: 50%;
      background: #ccc;
      margin: 0 auto 10px;
      line-height: 35px;
      color: white;
      font-weight: bold;
      transition: 0.3s ease;
    }

    .step.active .circle {
      background: #4CAF50;
      box-shadow: 0 0 10px #4CAF50;
    }

    .step.done .circle {
      background: #2196F3;
    }

    .step p {
      font-weight: bold;
      font-size: 13px;
      color: #333;
    }

    .back-home {
      text-align: center;
      margin-top: 20px;
    }

    .back-home a {
      display: inline-block;
      padding: 10px 18px;
      background: #1976d2;
      color: white;
      border-radius: 6px;
      text-decoration: none;
      transition: 0.3s;
    }

    .back-home a:hover {
      background: #0d47a1;
    }

    @media (max-width: 600px) {
      .container {
        margin: 20px;
        padding: 20px;
      }
      .tracker {
        flex-direction: column;
        align-items: center;
      }
      .tracker::before {
        display: none;
      }
    }
  </style>
</head>
<body>
  <header>
    <h1><i class="fas fa-tint"></i> BloodTest Online - Track Booking</h1>
  </header>

  <div class="container">
    <h2>Track Your Booking</h2>
    <form method="POST" action="tracking.php">
      <div class="form-group">
        <label for="booking_ref">Booking Reference Number</label>
        <input type="text" name="booking_ref" placeholder="Enter your booking ID" required>
      </div>
      <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" name="email" placeholder="Enter your registered email" required>
      </div>
      <button type="submit" class="btn">Track Booking</button>
    </form>

    <?php if($error): ?>
      <div class="error-message"><?php echo $error; ?></div>
    <?php endif; ?>

    <?php if($booking): ?>
      <div class="booking-card">
        <h3>Booking Details</h3>
        <p><strong>Name:</strong> <?php echo htmlspecialchars($booking['fullname']); ?></p>
        <p><strong>Test:</strong> <?php echo htmlspecialchars($booking['test_name']); ?></p>
        <p><strong>Date:</strong> <?php echo htmlspecialchars($booking['booking_date']); ?></p>
        <p><strong>Time:</strong> <?php echo htmlspecialchars($booking['booking_time']); ?></p>

        <?php
          $status = strtolower($booking['status'] ?? 'pending');
          $steps = ['pending', 'sample collected', 'processing', 'completed'];
          $currentStep = array_search($status, $steps);
        ?>

        <div class="tracker">
          <?php foreach($steps as $index => $step): ?>
            <div class="step 
              <?php 
                if($index < $currentStep) echo 'done'; 
                elseif($index == $currentStep) echo 'active'; 
              ?>">
              <div class="circle"><?php echo $index + 1; ?></div>
              <p><?php echo ucfirst($step); ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="back-home">
        <a href="home.html"><i class="fas fa-arrow-left"></i> Back to Home</a>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>
